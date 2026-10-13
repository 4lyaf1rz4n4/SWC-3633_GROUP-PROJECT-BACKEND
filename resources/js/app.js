<<<<<<< HEAD

let bookingEventId = null;

// Open the booking modal.
function openBookingModal(id) {
    const event = getEvent(id);
    if (!event) return;

    bookingEventId = event.id;

    $('bookingEventTitle').textContent = event.title;
    $('bookingEventDate').textContent = formatDate(event.date);
    $('bookingEventTime').textContent = event.time;
    $('bookingEventVenue').textContent = event.venue;
    $('bookingEventLocation').textContent = event.location;
    $('bookingEventPrice').textContent = money(event.price);

    $('ticketQuantity').value = 1;
    updateBookingTotal();

    $('eventModal').hidden = true;
    $('bookingModal').hidden = false;

    $('bookingName').focus();
}

// Close the booking modal.
function closeBookingModal() {
    $('bookingModal').hidden = true;
    bookingEventId = null;
}

// Calculate the booking total.
function updateBookingTotal() {
    const event = getEvent(bookingEventId);
    if (!event) return;

    const quantityInput = $('ticketQuantity');
    const quantity = Number(quantityInput.value);

    const validQuantity =
        Number.isInteger(quantity) &&
        quantity >= 1 &&
        quantity <= 10;

    if (!validQuantity) {
        $('bookingTotal').textContent = '—';
        $('bookingTotalNote').textContent = 'Enter 1–10 tickets';
        return;
    }

    $('bookingTotal').textContent =
        money(event.price * quantity);

    $('bookingTotalNote').textContent =
        quantity + (quantity === 1 ? ' ticket' : ' tickets');
}

// Book Now opens the booking form.
function bookEvent(id) {
    openBookingModal(id);
}

// Close the event details modal.
$('closeEventModal').addEventListener('click', closeEventModal);

// Booking modal buttons.
$('closeBookingModal').addEventListener('click', closeBookingModal);
$('cancelBookingModal').addEventListener('click', closeBookingModal);

// Close modal when clicking its backdrop.
$('bookingModal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeBookingModal();
    }
});

// Decrease ticket quantity.
$('decreaseTickets').addEventListener('click', function () {
    const input = $('ticketQuantity');

    input.value = Math.max(
        1,
        Number(input.value || 1) - 1
    );

    updateBookingTotal();
});

// Increase ticket quantity.
$('increaseTickets').addEventListener('click', function () {
    const input = $('ticketQuantity');

    input.value = Math.min(
        10,
        Number(input.value || 1) + 1
    );

    updateBookingTotal();
});

// Update total when quantity changes.
$('ticketQuantity').addEventListener(
    'input',
    updateBookingTotal
);

// Submit demo booking.
$('bookingForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const selectedEvent = getEvent(bookingEventId);
    if (!selectedEvent) return;

    const form = this;

    if (!form.reportValidity()) return;

    const name = $('bookingName').value.trim();
    const email = $('bookingEmail').value.trim();
    const tickets = Number($('ticketQuantity').value);

    if (
        !name ||
        !email ||
        !Number.isInteger(tickets) ||
        tickets < 1 ||
        tickets > 10
    ) {
        window.alert('Please check your booking details.');
        return;
    }

    if (
        selectedEvent.available_tickets !== undefined &&
        tickets > Number(selectedEvent.available_tickets)
    ) {
        window.alert('Not enough tickets are available.');
        return;
    }

    const total = selectedEvent.price * tickets;

    const confirmed = window.confirm(
        'Confirm your demo booking?\n\n' +
        'Event: ' + selectedEvent.title + '\n' +
        'Name: ' + name + '\n' +
        'Email: ' + email + '\n' +
        'Tickets: ' + tickets + '\n' +
        'Total: ' + money(total) + '\n\n' +
        'No real booking or payment will be submitted.'
    );

    if (!confirmed) return;

    bookings.push({
        id: Date.now(),
        eventId: selectedEvent.id,
        tickets: tickets,
        customerName: name,
        customerEmail: email,
        status: 'Confirmed'
    });

    saveDemoState();
    closeBookingModal();
    renderAll();

    window.alert(
        'Demo booking created successfully. ' +
        'It has not been saved to the server.'
    );

    window.location.href = "{{ url('/bookings') }}";
});
=======
//
>>>>>>> origin/main
