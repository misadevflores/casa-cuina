<x-filament-panels::page>
    <div class="calendar-container">
        <div id="calendar"></div>
    </div>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">
        <style>
            .calendar-container {
                padding: 1rem;
                background: white;
                border-radius: 0.5rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }
            #calendar {
                max-width: 1100px;
                margin: 0 auto;
            }
            .fc-event {
                cursor: pointer;
            }
            .fc-toolbar-title {
                font-size: 1.25rem !important;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var calendarEl = document.getElementById('calendar');
                
                var events = @json($this->getEvents());
                
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,listWeek'
                    },
                    events: events,
                    eventClick: function(info) {
                        var props = info.event.extendedProps;
                        var message = 'Tipo: ' + (props.type === 'event' ? 'Evento' : 'Brunch') + '\n';
                        message += 'Cliente: ' + info.event.title + '\n';
                        message += 'Teléfono: ' + props.phone + '\n';
                        message += 'Invitados: ' + props.guests + '\n';
                        message += 'Descripción: ' + props.description;
                        
                        alert(message);
                    },
                    locale: 'es',
                    buttonText: {
                        today: 'Hoy',
                        month: 'Mes',
                        week: 'Semana',
                        list: 'Lista'
                    },
                    allDayText: 'Todo el día',
                    moreLinkText: 'más',
                    noEventsText: 'No hay eventos para mostrar'
                });
                
                calendar.render();
            });
        </script>
    @endpush
</x-filament-panels::page>
