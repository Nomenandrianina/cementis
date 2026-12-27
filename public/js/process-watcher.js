/**
 * Notifications de fin des étapes du workflow de scoring (commandes en arrière-plan).
 *
 * Fonctionnement :
 *  1. Quand l'utilisateur lance (ou reprend) une étape, la page appelle ProcessWatcher.watch(id, nom).
 *     La liste des étapes surveillées est gardée dans le localStorage : elle survit au rechargement
 *     et au changement de page.
 *  2. Tant qu'il y a des étapes surveillées, on interroge route('process.status') toutes les 5 s.
 *  3. Dès qu'une étape passe à "completed" ou "error", on prévient l'utilisateur, sur n'importe
 *     quelle page de l'application :
 *       - sur la page du workflow : fenêtre SweetAlert, puis rechargement de la page ;
 *       - ailleurs : notification "toast" en haut à droite, avec un bouton vers le workflow ;
 *       - si l'onglet est en arrière-plan : notification du navigateur (si autorisée) ;
 *       - la cloche de notifications est rafraîchie.
 *  4. Si Pusher est actif (BROADCAST_DRIVER=pusher), l'événement temps réel "job.completed" est
 *     aussi écouté : la notification arrive alors immédiatement, sans attendre le prochain sondage.
 *
 * Configuration (définie dans layouts/app.blade.php) : window.ProcessWatcherConfig = { statusUrl, processUrl }
 */
(function () {
    'use strict';

    var config = window.ProcessWatcherConfig || {};
    if (!config.statusUrl) {
        return;
    }

    var STORAGE_KEY  = 'cementis.process.watch';
    var POLL_DELAY   = 5000;                 // 5 secondes
    var MAX_WATCH_MS = 6 * 60 * 60 * 1000;   // on abandonne une surveillance après 6 h (timeout du job : 4 h)
    var FINISHED     = ['completed', 'error'];

    var pollTimer = null;

    // ---------- Liste des étapes surveillées (localStorage, partagée entre onglets) ----------
    function load() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        } catch (e) {
            return {};
        }
    }

    function save(watched) {
        if (Object.keys(watched).length) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(watched));
        } else {
            localStorage.removeItem(STORAGE_KEY);
        }
    }

    function isWatched(id) {
        return Object.prototype.hasOwnProperty.call(load(), String(id));
    }

    function unwatch(id) {
        var watched = load();
        delete watched[String(id)];
        save(watched);
    }

    function watch(id, name) {
        var watched = load();
        watched[String(id)] = { name: name || ('Étape ' + id), since: Date.now() };
        save(watched);
        askBrowserPermission();
        schedulePoll(1500);
    }

    // ---------- Notification à l'utilisateur ----------
    function askBrowserPermission() {
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }

    function isProcessPage() {
        return !!document.querySelector('[data-process-page]');
    }

    function notify(name, status) {
        var success = status === 'completed';
        var title   = success ? 'Processus terminé' : 'Processus en erreur';
        var text    = success
            ? 'L\'étape « ' + name + ' » est terminée avec succès.'
            : 'L\'étape « ' + name + ' » s\'est arrêtée sur une erreur. Vous pouvez la reprendre depuis le workflow.';

        // Notification du navigateur si l'onglet n'est pas au premier plan
        if (document.hidden && 'Notification' in window && Notification.permission === 'granted') {
            try {
                var n = new Notification(title, { body: text, tag: 'process-' + name });
                n.onclick = function () {
                    window.focus();
                    if (config.processUrl) window.location.href = config.processUrl;
                };
            } catch (e) { /* navigateur sans support : on ignore */ }
        }

        // Rafraîchir la cloche (fonction définie dans layouts/app.blade.php)
        if (typeof window.updateNotifications === 'function') {
            window.updateNotifications();
        }

        if (typeof Swal === 'undefined') {
            alert(title + '\n\n' + text);
            if (isProcessPage()) window.location.reload();
            return;
        }

        if (isProcessPage()) {
            // Sur le workflow : on affiche puis on recharge pour mettre à jour les étapes
            Swal.fire({
                icon: success ? 'success' : 'error',
                title: title,
                text: text,
                confirmButtonText: 'Ok'
            }).then(function () {
                window.location.reload();
            });
            return;
        }

        // Ailleurs : toast discret en haut à droite
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: success ? 'success' : 'error',
            title: title,
            text: text,
            showConfirmButton: !!config.processUrl,
            confirmButtonText: 'Voir le workflow',
            showCloseButton: true,
            timer: success ? 10000 : undefined, // une erreur reste affichée jusqu'à fermeture
            timerProgressBar: success
        }).then(function (result) {
            if (result.isConfirmed && config.processUrl) {
                window.location.href = config.processUrl;
            }
        });
    }

    function handleFinished(id, name, status) {
        if (FINISHED.indexOf(status) === -1 || !isWatched(id)) {
            return;
        }
        unwatch(id); // avant notify : un autre onglet ne notifiera pas une 2e fois
        notify(name, status);
    }

    // ---------- Sondage du serveur ----------
    function schedulePoll(delay) {
        clearTimeout(pollTimer);
        pollTimer = setTimeout(poll, delay === undefined ? POLL_DELAY : delay);
    }

    function poll() {
        var watched = load();
        var now = Date.now();

        // Abandonner les surveillances trop anciennes
        Object.keys(watched).forEach(function (id) {
            if (now - (watched[id].since || now) > MAX_WATCH_MS) {
                delete watched[id];
            }
        });
        save(watched);

        var ids = Object.keys(watched);
        if (!ids.length) {
            return; // plus rien à surveiller : on arrête de sonder
        }

        fetch(config.statusUrl + '?steps=' + ids.join(','), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
            .then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(function (data) {
                (data.steps || []).forEach(function (step) {
                    handleFinished(step.id, step.name, step.status);
                });
            })
            .catch(function (error) {
                console.warn('ProcessWatcher : état des étapes indisponible', error);
            })
            .finally(function () {
                schedulePoll();
            });
    }

    // ---------- Temps réel (Pusher / Laravel Echo), si disponible ----------
    if (window.Echo && typeof window.Echo.channel === 'function') {
        try {
            window.Echo.channel('job-completed').listen('.job.completed', function (event) {
                if (event && event.process) {
                    handleFinished(event.process.id, event.process.name, event.status);
                }
            });
        } catch (e) {
            console.warn('ProcessWatcher : écoute temps réel indisponible', e);
        }
    }

    // Un autre onglet a lancé une étape : on démarre aussi le sondage ici
    window.addEventListener('storage', function (e) {
        if (e.key === STORAGE_KEY && e.newValue) {
            schedulePoll(1000);
        }
    });

    // Reprendre la surveillance après un rechargement / changement de page
    function init() {
        // Sur la page du workflow, toute étape affichée "en cours" est surveillée automatiquement
        document.querySelectorAll('[data-step-id][data-step-status="in_progress"]').forEach(function (el) {
            if (!isWatched(el.dataset.stepId)) {
                var watched = load();
                watched[el.dataset.stepId] = { name: el.dataset.stepName, since: Date.now() };
                save(watched);
            }
        });

        if (Object.keys(load()).length) {
            schedulePoll(1000);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.ProcessWatcher = {
        watch: watch,
        unwatch: unwatch,
        isWatched: isWatched
    };
})();
