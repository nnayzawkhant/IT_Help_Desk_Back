@extends('layouts.app')

@section('content')
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Tickets</h2>
    <div id="tickets-root">
      <p>Loading tickets...</p>
    </div>
  </div>

  <script>
    fetch('/api/helpdesk/tickets')
      .then(r => r.json())
      .then(data => {
        const root = document.getElementById('tickets-root');
        if (!data || !data.data || data.data.length === 0) { root.innerHTML = '<p>No tickets found.</p>'; return; }
        const ul = document.createElement('ul');
        data.data.forEach(t => {
          const li = document.createElement('li');
          li.innerHTML = `<a href="/helpdesk/tickets/${t.id}" class="text-blue-600">${t.title} (${t.ticket_number || ''})</a>`;
          ul.appendChild(li);
        });
        root.innerHTML = '';
        root.appendChild(ul);
      })
      .catch(err => { document.getElementById('tickets-root').innerHTML = '<p>Error loading tickets</p>'; });
  </script>
@endsection
