@extends('layouts.app')

@section('content')
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Ticket</h2>
    <div id="ticket-root">
      <p>Loading ticket...</p>
    </div>
  </div>

  <script>
    const ticketId = '{{ $id }}';
    fetch('/api/helpdesk/tickets/' + ticketId)
      .then(r => r.json())
      .then(t => {
        const root = document.getElementById('ticket-root');
        if (!t || t.message==='Not found') { root.innerHTML = '<p>Ticket not found</p>'; return; }
        root.innerHTML = `
          <h3 class="text-lg font-bold">${t.title}</h3>
          <p class="text-sm text-gray-600">#${t.ticket_number} — ${t.priority} — ${t.status}</p>
          <div class="mt-4">${t.description || ''}</div>
          <div class="mt-4 text-green-700">Resolution: ${t.resolution_note || '-'}</div>
        `;
      })
      .catch(err => { document.getElementById('ticket-root').innerHTML = '<p>Error loading ticket</p>'; });
  </script>
@endsection
