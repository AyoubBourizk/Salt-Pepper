<div class="container" style="padding: 4rem 0;">
    <div class="reveal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 style="margin-bottom: 0.5rem;">Mon Calendrier</h1>
                <p style="color: var(--text-muted);">Vue d'ensemble de vos rendez-vous.</p>
            </div>
            <a href="<?= e(basePath()) ?>/dashboard/medecin" class="btn btn-outline"><i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i> Retour</a>
        </div>

        <div class="card" style="padding: 1.5rem; background: white; color: black;">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- FullCalendar CSS & JS -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            locale: 'fr',
            slotMinTime: '08:00:00',
            slotMaxTime: '20:00:00',
            allDaySlot: false,
            events: '<?= e(basePath()) ?>/dashboard/medecin/appointments/json',
            eventClick: function(info) {
                alert('Patient: ' + info.event.title + '\nStatut: ' + info.event.extendedProps.statut + '\nType: ' + info.event.extendedProps.type);
            }
        });
        calendar.render();
    });
</script>
