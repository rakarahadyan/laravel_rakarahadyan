<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Hospital</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data_patients as $p)
        <tr id="pasien-{{ $p->id }}">
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->address }}</td>
            <td>{{ $p->phone }}</td>
            <td>{{ $p->hospital_name }}</td>
            <td>
                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $p->id }}">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
