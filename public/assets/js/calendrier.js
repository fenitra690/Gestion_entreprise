document.addEventListener('DOMContentLoaded', function() {
    let calendarEl = document.getElementById('calendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listMonth'
        },
        events: entretiens.map(e => ({
            id: e.id,
            title: "●",
            start: e.date_entretien
        })),
        dateClick: function(info) {
            // Redirection vers la page liste_entretien.php avec la date en GET
            window.location.href = `/entretien/postes?date=${info.dateStr}`;
        }
    });

    calendar.render();
});
