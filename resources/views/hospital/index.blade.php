@extends('layouts.app')
@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<h1 class="h3 mb-4 text-gray-800">Data Rumah Sakit</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <!-- Button Tambah -->
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addHospitalModal">
            + Tambah Rumah Sakit
        </button>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Address</th><th>Email</th><th>Phone</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rs as $r)
                <tr id="rs-{{ $r->id }}">
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->address }}</td>
                    <td>{{ $r->email }}</td>
                    <td>{{ $r->phone }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm edit-btn"
                            data-id="{{ $r->id }}"
                            data-name="{{ $r->name }}"
                            data-address="{{ $r->address }}"
                            data-email="{{ $r->email }}"
                            data-phone="{{ $r->phone }}"
                            data-toggle="modal" data-target="#editHospitalModal"
                            onclick="
                                $('#hospital-id').val($(this).data('id'));
                                $('#edit-name').val($(this).data('name'));
                                $('#edit-address').val($(this).data('address'));
                                $('#edit-email').val($(this).data('email'));
                                $('#edit-phone').val($(this).data('phone'));
                            ">
                            Edit
                        </button>
        
                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $r->id }}" 
                        onclick='
                            let id = $(this).data("id");
                            if(confirm("Yakin hapus data?")){
                                $.ajax({
                                    url: "/hospital/delete",
                                    type: "post",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        hospital_id: id
                                    },
                                    success: function(res){
                                        if(res.success){
                                            $("#rs-"+id).remove();
                                        }
                                    }
                                });
                            }
                        '>Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Hospital -->
<div class="modal fade" id="addHospitalModal" tabindex="-1" aria-labelledby="addHospitalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('hospital.store') }}" method="POST">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addHospitalModalLabel">Tambah Hospital</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label>Name</label>
                  <input type="text" name="store_name" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Address</label>
                  <input type="text" name="store_address" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Email</label>
                  <input type="email" name="store_email" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Phone</label>
                  <input type="text" name="store_phone" class="form-control" required>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </div>
    </form>
  </div>
</div>

<!-- Modal Edit Hospital -->
<div class="modal fade" id="editHospitalModal" tabindex="-1" aria-labelledby="editHospitalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('hospital.update') }}" method="POST">
        @csrf
        <input type="hidden" name="hospital_id" id="hospital-id">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editHospitalModalLabel">Edit Hospital</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label>Name</label>
                  <input type="text" name="edit_name" id="edit-name" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Address</label>
                  <input type="text" name="edit_address" id="edit-address" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Email</label>
                  <input type="email" name="edit_email" id="edit-email" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label>Phone</label>
                  <input type="text" name="edit_phone" id="edit-phone" class="form-control" required>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </div>
    </form>
  </div>
</div>

<script>
// $(document).on('click','.delete-btn',function(){
//     let id = $(this).data('id');
//     if(confirm("Are you sure want to delete data?")){
//         $.ajax({
//             url:"/hospital/"+id,
//             type:"DELETE",
//             data:{_token:"{{ csrf_token() }}"},
//             success:function(res){
//                 if(res.success){
//                     $("#rs-"+id).remove();
//                 }
//             }
//         })
//     }
// })
</script>
@endsection
