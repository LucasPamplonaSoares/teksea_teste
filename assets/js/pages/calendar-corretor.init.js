document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        editable: true,
        selectable: true,
        events: '/manager/agenda/load',

        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            day: 'Dia',
            list: 'Lista'
        },

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },

        // Clique em um DIA → abrir modal
        dateClick: function (info) {
            let clickedDate = info.date;

            clickedDate.setHours(9);
            clickedDate.setMinutes(0);
            clickedDate.setSeconds(0);

            let formatted = clickedDate.toISOString().slice(0, 16);

            // Preenche input
            document.getElementById('event-start').value = formatted;

            // Abre o modal corretamente
            $('#modalNovoEvento').modal('show');
        },

        eventClick: function(info) {
            const event = info.event;
            const props = event.extendedProps;

            // Preenche os dados no modal
            $('#eventId').text(event.id);
            $('#eventTitle').text(event.title);
            $('#eventDescription').text(props.description || 'Sem descrição');
            $('#eventStart').text(event.start ? event.start.toLocaleString('pt-BR') : '—');
            $('#eventEnd').text(event.end ? event.end.toLocaleString('pt-BR') : '—');
            $('#eventCategory').text(props.category || 'Não informado');
            $('#eventCreator').text(props.creator || 'Não informado');

            // Limpa e insere participantes
            const participantsList = $('#eventParticipants');
            participantsList.empty();

            if (props.participants && props.participants.length > 0) {
                props.participants.forEach(name => {
                    participantsList.append(`<li>${name}</li>`);
                });
            } else {
                participantsList.append('<li>Sem participantes adicionais</li>');
            }

            $('#btnEditEvent').attr('href', '/manager/agenda/' + event.id + '/edit');


            // Abre o modal
            $('#eventDetailsModal').modal('show');
        },

        eventDidMount: function(info) {
            if (info.event.extendedProps.category) {
                info.el.classList.add(info.event.extendedProps.category);
            }
        }
    });

    calendar.render();

    // 📌 Enviar formulário e recarregar eventos
    $('#formNovoEvento').on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.post("/manager/agenda/store", formData, function () {
            $('#modalNovoEvento').modal('hide');
            calendar.refetchEvents();
        }).fail(function () {
            alert("Erro ao salvar evento!");
        });
    });
});
