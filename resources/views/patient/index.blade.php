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

<h1 class="h3 mb-2 text-gray-800">Data Pasien</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <!-- Button Tambah -->
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#addModal">
            + Tambah Pasien
        </button>
        
        <div class="mb-3">
            <select id="filter-rs" class="form-control w-25"
                onchange="
                    let rs_id = $(this).val();
                    let url = rs_id ? '/patient/filter/' + rs_id : '/patient/filter/0';
                    
                    if (rs_id) {
                        $.ajax({
                            url: url,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                let rows = '';
                                data.forEach(function(p) {
                                    rows += `<tr id='row-${p.id}'>
                                                <td>${p.id}</td>
                                                <td>${p.name}</td>
                                                <td>${p.address}</td>
                                                <td>${p.phone}</td>
                                                <td>${p.hospital_name}</td>
                                                <td>
                                                    <button class='btn btn-warning btn-sm edit-btn'
                                                        data-id='${p.id}'
                                                        data-name='${p.name}'
                                                        data-address='${p.address}'
                                                        data-phone='${p.phone}'
                                                        data-hospital='${p.hospital_id}'
                                                        data-toggle='modal' data-target='#editModal'>
                                                        Edit
                                                    </button>
                                                    <button class='btn btn-danger btn-sm delete-btn' data-id='${p.id}'>Hapus</button>
                                                </td>
                                            </tr>`;
                                });
                                $('#patient-table tbody').html(rows);
                            },
                            error: function(xhr, status, error) {
                                console.error('Terjadi kesalahan:', error);
                            }
                        });
                    } else {
                        location.reload();
                    }
                ">
                <option value="">-- Semua Rumah Sakit --</option>
                @foreach($data_hospital as $r)
                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                @endforeach
            </select>
        
        </div>
        
        <table class="table table-bordered" id="patient-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pasien</th>
                    <th>Alamat</th>
                    <th>No Telpon</th>
                    <th>Rumah Sakit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_patients as $p)
                <tr id="row-{{ $p->id }}">
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->address }}</td>
                    <td>{{ $p->phone }}</td>
                    <td>{{ $p->hospital_name }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm edit-btn"
                            data-id="{{ $p->id }}"
                            data-name="{{ $p->name }}"
                            data-address="{{ $p->address }}"
                            data-phone="{{ $p->phone }}"
                            data-hospital="{{ $p->hospital_id }}"
                            data-toggle="modal" data-target="#editModal"
                            onclick="
                                $('#patient-id').val($(this).data('id'));
                                $('#edit-name').val($(this).data('name'));
                                $('#edit-address').val($(this).data('address'));
                                $('#edit-phone').val($(this).data('phone'));
                                $('#edit-hospital').val($(this).data('hospital'));
                            ">
                            Edit
                        </button>
        
                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $p->id }}" 
                        onclick='
                            let id = $(this).data("id");
                            if(confirm("Yakin hapus data?")){
                                $.ajax({
                                    url: "/patient/delete",
                                    type: "post",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        patient_id: id
                                    },
                                    success: function(res){
                                        if(res.success){
                                            $("#row-"+id).remove();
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

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="{{ route('patient.store') }}" method="POST">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Pasien</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="store_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="store_address" class="form-control" required>
            </div>
            <div class="form-group">
                <label>No Telpon</label>
                <input type="text" name="store_phone" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Rumah Sakit</label>
                <select name="store_hospital_id" class="form-control" required>
                    @foreach($data_hospital as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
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

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="{{ route('patient.update') }}" method="POST">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Pasien</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="patient-id" name="patient_id" class="form-control" required>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" id="edit-name" name="edit_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" id="edit-address" name="edit_address" class="form-control" required>
            </div>
            <div class="form-group">
                <label>No Telpon</label>
                <input type="text" id="edit-phone" name="edit_phone" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Rumah Sakit</label>
                <select name="edit_hospital_id" id="edit-hospital" class="form-control" required>
                    @foreach($data_hospital as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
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
@endsection

@section('scripts')
<script>
// $(document).ready(function(){
    // Delete via AJAX
    $(document).on("click", ".delete-btn", function(){
        let id = $(this).data("id");
        if(confirm("Yakin hapus data?")){
            $.ajax({
                url: "/patient/delete/" + id,
                type: "DELETE",
                data: {_token: "{{ csrf_token() }}"},
                success: function(res){
                    if(res.success){
                        $("#row-"+id).remove();
                    }
                }
            });
        }
    });

    // Filter Pasien by rumah sakit
    function filterPatient(element){
        let rs_id = $(element).val();
        let url = rs_id ? "/patient/filter/"+rs_id : "/patient/filter/0";
        // console.log(url);
    
        if(rs_id){
            $.get(url, function(data){
                let rows = "";
                data.forEach(function(p){
                    rows += `<tr id="row-${p.id}">
                                <td>${p.id}</td>
                                <td>${p.name}</td>
                                <td>${p.address}</td>
                                <td>${p.phone}</td>
                                <td>${p.hospital_name}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm edit-btn"
                                        data-id="${p.id}"
                                        data-name="${p.name}"
                                        data-address="${p.address}"
                                        data-phone="${p.phone}"
                                        data-hospital="${p.hospital_id}"
                                        data-toggle="modal" data-target="#editModal">
                                        Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-btn" data-id="${p.id}">Hapus</button>
                                </td>
                             </tr>`;
                });
                $("#patient-table tbody").html(rows);
            });
        } else {
            location.reload();
        }
    }

    // Buka modal edit + isi form
    function editPatient(button){
        // console.log("cek");
        
        let id = $(button).data("id");
        $("#patient-id").val(id);
        $("#edit-name").val($(button).data("name"));
        $("#edit-address").val($(button).data("address"));
        $("#edit-phone").val($(button).data("phone"));
        $("#edit-hospital").val($(button).data("hospital"));
    }
// });
</script>
@endsection
