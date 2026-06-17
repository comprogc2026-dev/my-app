@extends('layouts.master')

@section('links')
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
  <!-- Toastr -->
  <link rel="stylesheet" href="{{asset('adminlte/plugins/toastr/toastr.min.css')}}">
@endsection

@section('css')

@endsection

@section('breadcrumb')
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">User Management</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">User Management</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
@endsection

@section('content')
    <!-- Main content -->
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-9" style="padding-top: 8px">
                    <h3 class="card-title">User List</h3>
                  </div>
                  <div class="col-md-3 text-right">
                    <div class="dropdown">
                      <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-cog"></i> Options
                      </button>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <!-- Add User -->
                        <a class="dropdown-item text-info" href="#" data-toggle="modal" data-target="#addModal"><i class="fas fa-plus"></i> Add User</a>
                        
                        <!-- Export Excel -->
                        <a class="dropdown-item text-success" href="{{ route('users.export.excel') }}"><i class="fas fa-file-excel"></i> Export to Excel</a>

                        <!-- Export PDF -->
                        <a class="dropdown-item text-danger" href="{{ route('users.export.pdf') }}"><i class="fas fa-file-pdf"></i> Export to PDF</a>
                      </div>
                    </div>
                  </div>
                </div>
                
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="users_table" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Firstname</th>
                    <th>Middlename</th>
                    <th>Lastname</th>
                    <th>Qualifier</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach ($users as $user)
                      <tr>
                        <td>{{ $user->firstname }}</td>
                        <td>{{ $user->middlename }}</td>
                        <td>{{ $user->lastname }}</td>
                        <td>{{ $user->qualifier }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                          @if ($user->status == 1)
                            <span class="badge badge-success">Active</span>
                          @else
                            <span class="badge badge-danger">Inactive</span>
                          @endif
                        </td>
                        <td>
                          <div class="btn-group" role="group">
                            <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                              Actions
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="#" onclick='showUpdateModal(
                                @json($user->id),
                                @json($user->firstname),
                                @json($user->middlename),
                                @json($user->lastname),
                                @json($user->qualifier),
                                @json($user->email),
                                @json($user->role)
                              )'>
                                <i class="fas fa-edit"></i> Update</a>
                              @if(Auth::user()->id != $user->id)
                                @if($user->status == 1)
                                <a class="dropdown-item" href="#" onclick='showDeleteModal(
                                  @json($user->id),
                                  @json($user->firstname),
                                  @json($user->middlename),
                                  @json($user->lastname),
                                  @json($user->qualifier),
                                  @json($user->email),
                                  @json($user->role)
                                  )'>
                                  <i class="fas fa-trash"></i> Delete</a>
                                @else
                                <a class="dropdown-item" href="#" onclick='showRestoreModal(
                                  @json($user->id),
                                  @json($user->firstname),
                                  @json($user->middlename),
                                  @json($user->lastname),
                                  @json($user->qualifier),
                                  @json($user->email),
                                  @json($user->role)
                                  )'>
                                  <i class="fas fa-undo"></i> Restore</a>
                                @endif
                                <a class="dropdown-item" href="#" onclick='showResetPasswordModal(
                                  @json($user->id),
                                  @json($user->firstname),
                                  @json($user->middlename),
                                  @json($user->lastname),
                                  @json($user->qualifier),
                                  )'>
                                  <i class="fas fa-key"></i> Reset Password</a>
                              @endif
                            </div>
                          </div>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    <!-- /.content -->

    <!-- ----------------------MODAL SECTION---------------------------- -->

    <!-- ADD USER MODAL -->
    <div class="modal fade" id="addModal" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
      <form method="POST" action="{{ route('user-management.store') }}">
        @csrf
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Add User</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="firstname">Firstname</label>
                <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter firstname">
              </div>
              <div class="form-group">
                <label for="middlename">Middlename</label>
                <input type="text" class="form-control" id="middlename" name="middlename" placeholder="Enter middlename">
              </div>
              <div class="form-group">
                <label for="lastname">Lastname</label>
                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Enter lastname">
              </div>
              <div class="form-group">
                <label for="qualifier">Qualifier</label>
                <input type="text" class="form-control" id="qualifier" name="qualifier" placeholder="Enter qualifier">
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email">
              </div>
              <div class="form-group">
                  <label for="role">Role</label>
                  <select class="form-control select2bs4" style="width: 100%;" id="role" name="role">
                    <option value="">Select Role</option>
                    <option value="superadmin">Superadmin</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                  </select>
              </div>
            </div>
            <!-- /.modal-body -->
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </form>
    </div>
    <!-- /.modal -->

    <!-- UPDATE USER MODAL -->
    <div class="modal fade" id="updateModal" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
      <form method="POST" action="{{ route('user-management.update') }}">
        @csrf
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Update User's Information</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="update_id" name="id">
              <div class="form-group">
                <label for="update_firstname">Firstname</label>
                <input type="text" class="form-control" id="update_firstname" name="firstname" placeholder="Enter firstname">
              </div>
              <div class="form-group">
                <label for="update_middlename">Middlename</label>
                <input type="text" class="form-control" id="update_middlename" name="middlename" placeholder="Enter middlename">
              </div>
              <div class="form-group">
                <label for="update_lastname">Lastname</label>
                <input type="text" class="form-control" id="update_lastname" name="lastname" placeholder="Enter lastname">
              </div>
              <div class="form-group">
                <label for="update_qualifier">Qualifier</label>
                <input type="text" class="form-control" id="update_qualifier" name="qualifier" placeholder="Enter qualifier">
              </div>
              <div class="form-group">
                <label for="update_email">Email</label>
                <input type="email" class="form-control" id="update_email" name="email" placeholder="Enter email">
              </div>
              <div class="form-group">
                  <label for="update_role">Role</label>
                  <select class="form-control select2bs4" style="width: 100%;" id="update_role" name="role">
                    <option value="">Select Role</option>
                    <option value="superadmin">Superadmin</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                  </select>
              </div>
            </div>
            <!-- /.modal-body -->
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </form>
    </div>
    <!-- /.modal -->

    <!-- DELETE USER MODAL -->
    <div class="modal fade" id="deleteModal" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <form method="POST" action="{{ route('user-management.delete') }}">
        @csrf
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Delete User</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="delete_id" name="id">
              <div class="form-group">
                <label for="delete_firstname">Firstname</label>
                <input type="text" class="form-control" id="delete_firstname" name="firstname" readonly>
              </div>
              <div class="form-group">
                <label for="delete_middlename">Middlename</label>
                <input type="text" class="form-control" id="delete_middlename" name="middlename" readonly>
              </div>
              <div class="form-group">
                <label for="delete_lastname">Lastname</label>
                <input type="text" class="form-control" id="delete_lastname" name="lastname" readonly>
              </div>
              <div class="form-group">
                <label for="delete_qualifier">Qualifier</label>
                <input type="text" class="form-control" id="delete_qualifier" name="qualifier" readonly>
              </div>
              <div class="form-group">
                <label for="delete_email">Email</label>
                <input type="email" class="form-control" id="delete_email" name="email" readonly>
              </div>
              <div class="form-group">
                  <label for="delete_role">Role</label>
                  <select class="form-control select2bs4" style="width: 100%;" id="delete_role" name="role" disabled>
                    <option value="">Select Role</option>
                    <option value="superadmin">Superadmin</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                  </select>
              </div>
            </div>
            <!-- /.modal-body -->
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-danger">Delete</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </form>
    </div>
    <!-- /.modal -->

    <!-- RESTORE USER MODAL -->
    <div class="modal fade" id="restoreModal" role="dialog" aria-labelledby="restoreModalLabel" aria-hidden="true">
      <form method="POST" action="{{ route('user-management.restore') }}">
        @csrf
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Restore User</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="restore_id" name="id">
              <div class="form-group">
                <label for="restore_firstname">Firstname</label>
                <input type="text" class="form-control" id="restore_firstname" name="firstname" readonly>
              </div>
              <div class="form-group">
                <label for="restore_middlename">Middlename</label>
                <input type="text" class="form-control" id="restore_middlename" name="middlename" readonly>
              </div>
              <div class="form-group">
                <label for="restore_lastname">Lastname</label>
                <input type="text" class="form-control" id="restore_lastname" name="lastname" readonly>
              </div>
              <div class="form-group">
                <label for="restore_qualifier">Qualifier</label>
                <input type="text" class="form-control" id="restore_qualifier" name="qualifier" readonly>
              </div>
              <div class="form-group">
                <label for="restore_email">Email</label>
                <input type="email" class="form-control" id="restore_email" name="email" readonly>
              </div>
              <div class="form-group">
                  <label for="restore_role">Role</label>
                  <select class="form-control select2bs4" style="width: 100%;" id="restore_role" name="role" disabled>
                    <option value="">Select Role</option>
                    <option value="superadmin">Superadmin</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                  </select>
              </div>
            </div>
            <!-- /.modal-body -->
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">Restore</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </form>
    </div>
    <!-- /.modal -->

    <!-- RESET USER PASSWORD MODAL -->
    <div class="modal fade" id="resetPasswordModal" role="dialog" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
      <form method="POST" action="{{ route('user-management.reset-password') }}">
        @csrf
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Reset User Password</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="resetPassword_id" name="id">
              <div class="form-group">
                <label for="resetPassword_firstname">Firstname</label>
                <input type="text" class="form-control" id="resetPassword_firstname" name="firstname" readonly>
              </div>
              <div class="form-group">
                <label for="resetPassword_middlename">Middlename</label>
                <input type="text" class="form-control" id="resetPassword_middlename" name="middlename" readonly>
              </div>
              <div class="form-group">
                <label for="resetPassword_lastname">Lastname</label>
                <input type="text" class="form-control" id="resetPassword_lastname" name="lastname" readonly>
              </div>
              <div class="form-group">
                <label for="resetPassword_qualifier">Qualifier</label>
                <input type="text" class="form-control" id="resetPassword_qualifier" name="qualifier" readonly>
              </div>
            </div>
            <!-- /.modal-body -->
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-warning">Reset Password</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </form>
    </div>
    <!-- /.modal -->
@endsection

@section('scripts')
<!-- DataTables  & Plugins -->
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<!-- Toastr -->
<script src="{{ asset('adminlte/plugins/toastr/toastr.min.js')}}"></script>
<script>
    @if(Session::has('error'))
        toastr.error('{{ Session::get('error') }}', 'Administrator', {timeOut: 5000, progressBar: true});
    @elseif(Session::has('success'))
        toastr.success('{{ Session::get('success') }}', 'Administrator', {timeOut: 5000, progressBar: true});
    @endif

    // Handle Validation Error Messages
    @if($errors->any())
        @foreach ($errors->all() as $error)
        toastr.error('{{ $error }}', 'Administrator', {timeOut: 5000, progressBar: true});
        @endforeach
    @endif
</script>
<script>
  $(function () {
    $("#users_table").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["excel", "pdf", "print"]
    }).buttons().container().appendTo('#users_table_wrapper .col-md-6:eq(0)');

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Initialize Select2 for modals
    $(document).ready(function(e){
      const $modal = $(e.target);

      $modal.find('.select2bs4').each(function(){
        $(this).select2('destroy');
        $(this).select2({
          theme: 'bootstrap4',
          dropdownParent: $modal
        });
      });
    });
  });

  // CRUD 
  $(document).ready(function(){
    // Show Update Modal
    window.showUpdateModal = function(id, firstname, middlename, lastname, qualifier, email, role) {
      $("#update_id").val(id);
      $("#update_firstname").val(firstname);
      $("#update_middlename").val(middlename);
      $("#update_lastname").val(lastname);
      $("#update_qualifier").val(qualifier);
      $("#update_email").val(email);
      $("#update_role").val(role).trigger('change');

      $("#updateModal").modal('show');
    }

    // Show Delete Modal
    window.showDeleteModal = function(id, firstname, middlename, lastname, qualifier, email, role) {
      $("#delete_id").val(id);
      $("#delete_firstname").val(firstname);
      $("#delete_middlename").val(middlename);
      $("#delete_lastname").val(lastname);
      $("#delete_qualifier").val(qualifier);
      $("#delete_email").val(email);
      $("#delete_role").val(role).trigger('change');

      $("#deleteModal").modal('show');
    }

    // Show Restore Modal
    window.showRestoreModal = function(id, firstname, middlename, lastname, qualifier, email, role) {
      $("#restore_id").val(id);
      $("#restore_firstname").val(firstname);
      $("#restore_middlename").val(middlename);
      $("#restore_lastname").val(lastname);
      $("#restore_qualifier").val(qualifier);
      $("#restore_email").val(email);
      $("#restore_role").val(role).trigger('change');

      $("#restoreModal").modal('show');
    }

    //Show Password Reset Modal
    window.showResetPasswordModal = function(id, firstname, middlename, lastname, qualifier) {
      $("#resetPassword_id").val(id);
      $("#resetPassword_firstname").val(firstname);
      $("#resetPassword_middlename").val(middlename);
      $("#resetPassword_lastname").val(lastname);
      $("#resetPassword_qualifier").val(qualifier);

      $("#resetPasswordModal").modal('show');
    }
  });
</script>
@endsection