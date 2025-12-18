@extends('layouts.app')
  
@section('content')
   <div class="container" style="min-height: 500px;margin-top:15px">      
        <div class="row content">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <div class="col-sm-12 text-left"> 
                <div class="alert alert-success mt-3" id="success_msg" style="display: none"></div>
                <div class="alert alert-danger mt-3" id="error_msg" style="display: none"></div>
                <h1 class="text-left">Contact Listing 
                    <a href="javascript:void(0)" onclick="check_master_contact()" class="float-end btn btn-info" style="float:right; margin-right: 10px;">Merge Contact</a>
                    <a href="{{route('contacts.create')}}" class="float-end btn btn-success" style="float:right; margin-right: 10px;">Add Contact</a>
                </h1>
                <hr>
                <div class="row mb-3">
                <div class="col-md-3">
                    <input type="text" id="filter_name" class="form-control" placeholder="Search Name">
                </div>

                <div class="col-md-3">
                    <input type="text" id="filter_email" class="form-control" placeholder="Search Email">
                </div>

                <div class="col-md-3">
                    <select id="filter_gender" class="form-control">
                        <option value="">All Genders</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary" id="filter_btn">Search</button>
                    <button class="btn btn-secondary" id="reset_btn">Reset</button>
                </div>
            </div>
                <div  class="table-responsive">
                    <table class="table table-striped text-center" id="datatable">
                        <thead>
                            <tr>
                                <th class="text-center">Sno.</th>
                                <th class="text-center"></th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Phone</th>
                                <th class="text-center">Gender</th>
                                <th class="text-center">Date Added</th>
                                <th class="text-center">Action</th>
                            </tr> 
                        </thead>
                        <tbody> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete contact Modal -->

    <div class="modal" tabindex="-1" id="del_model" >
        <div class="modal-dialog">
            <form id="del_form" method="POST" action="" enctype="multipart/form-data">  
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Contact</h5>
                        <button type="button" class="btn-close" onclick='$("#del_model").modal("hide")'  data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure want to delete this contact?</p>
                        <input type="hidden" name="del_id" id="del_id" value="">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick='$("#del_model").modal("hide")' data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" type="submit" class="btn btn-primary">Delete</button>
                    </div>
                </div>
            </form>
        </div>
    </div> 

    <!-- Master Contact Selection Modal -->
    <div class="modal " id="mergeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="merge_form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Master Contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body" id="merge_contacts_list">
                        <!-- Dynamic content -->
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Continue</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Merge Confirmation Modal -->
    <div class="modal " id="mergeConfirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Merge</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p>
                        Are you sure you want to merge the selected contacts?
                    </p>
                    <p>
                        <strong>Master Contact:</strong>
                        <span id="confirm_master"></span>
                    </p>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" id="final_merge_btn">Merge Contacts</button>
                </div>
            </div>
        </div>
    </div>


@endsection
 @push('js')
<script> 
    let table = new DataTable('#datatable', {
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('contacts.list-filter') }}",
            data: function (d) {
                d.name   = $('#filter_name').val();
                d.email  = $('#filter_email').val();
                d.gender = $('#filter_gender').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'checkbox', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'gender', name: 'gender' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });


    $('#filter_btn').on('click', function () {
        table.ajax.reload();
    });

    $('#reset_btn').on('click', function () {
        $('#filter_name').val('');
        $('#filter_email').val('');
        $('#filter_gender').val('');
        table.ajax.reload();
    });

    function del_contact(id){
        $("#del_id").val(id);
        $("#del_model").modal('show');
    }

    $("#del_form").on('submit',function(e){
        e.preventDefault();
        var id = $("#del_id").val();
        var csrf_token = $('input[name="_token"]').val(); 
        $.ajax({
            url: "{{route('contacts.delete')}}",
            method: 'POST',
            data: {
                id : id,
                _token: csrf_token
            }, 
            success: function (res) {
                $("#del_model").modal("hide");
                $("#success_msg").html('Contact Deleted successfully');
                $("#success_msg").show(); 
                table.row('#rowId' + id).remove().draw(false); 
                setTimeout(function() {
                   $("#success_msg").hide(); 
                }, 1000); 
            },
            error: function (err) {
                toastr.error('Validation failed');
            }
        });
    })

    //for checking contact for merge
    let selectedContacts = [];
    let masterContactId = null;

    function check_master_contact() {

        selectedContacts = [];

        $(".checked_contacts:checked").each(function () {
            let row = $(this).closest('tr');

            selectedContacts.push({
                id: $(this).val(),
                name: row.find('td:eq(2)').text(),
                email: row.find('td:eq(3)').text(),
                phone: row.find('td:eq(4)').text()
            });
        });

        if (selectedContacts.length < 2) {
            $("#error_msg").html('Please select at least 2 contacts');
            $("#error_msg").show();
            setTimeout(() => $("#error_msg").hide(), 1500);
            return;
        }

        renderMasterSelection();
        $("#mergeModal").modal('show');
    }

    function renderMasterSelection() {

        let html = `<table class="table table-bordered">
            <thead>
                <tr>
                    <th>Master</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                </tr>
            </thead><tbody>`;

        selectedContacts.forEach(c => {
            html += `
                <tr>
                    <td class="text-center">
                        <input type="radio" name="master_contact" value="${c.id}">
                    </td>
                    <td>${c.name}</td>
                    <td>${c.email}</td>
                    <td>${c.phone}</td>
                </tr>`;
        });

        html += `</tbody></table>`;

        $("#merge_contacts_list").html(html);
    }

    $("#merge_form").on('submit', function (e) {
        e.preventDefault();

        masterContactId = $("input[name='master_contact']:checked").val();

        if (!masterContactId) {
            alert('Please select a master contact');
            return;
        }

        let master = selectedContacts.find(c => c.id == masterContactId);

        $("#confirm_master").text(master.name + ' (' + master.email + ')');

        $("#mergeModal").modal('hide');
        $("#mergeConfirmModal").modal('show');
    });

    $("#final_merge_btn").on('click', function () {

    let secondaryIds = selectedContacts
        .filter(c => c.id != masterContactId)
        .map(c => c.id);

        $.ajax({
            url: "{{ route('contacts.merge') }}",
            type: "POST",
            data: {
                master_id: masterContactId,
                secondary_ids: secondaryIds,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function () {

                $("#mergeConfirmModal").modal('hide');

                $("#success_msg")
                    .html('Contacts merged successfully')
                    .show();

                // Optionally remove merged rows
                secondaryIds.forEach(id => {
                    table.row('#rowId' + id).remove();
                });

                table.draw(false);

                setTimeout(() => $("#success_msg").hide(), 2000);
            },
            error: function () {
                alert('Merge failed');
            }
        });
    });



</script>

@endpush