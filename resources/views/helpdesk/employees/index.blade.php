@extends('layouts.app')

@section('content')
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Employees</h2>
    <div id="employees-root">
      <p>Loading employees...</p>
    </div>
  </div>

  <script>
    fetch('/api/helpdesk/employees')
      .then(r => r.json())
      .then(data => {
        const root = document.getElementById('employees-root');
        if (!data || data.length === 0) { root.innerHTML = '<p>No employees found.</p>'; return; }
        const ul = document.createElement('ul');
        data.forEach(e => {
          const li = document.createElement('li');
          li.textContent = e.title + ' (' + (e.employee_id || '') + ') - ' + (e.email || '');
          ul.appendChild(li);
        });
        root.innerHTML = '';
        root.appendChild(ul);
      })
      .catch(err => { document.getElementById('employees-root').innerHTML = '<p>Error loading employees</p>'; });
  </script>
@endsection
