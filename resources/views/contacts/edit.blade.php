@extends('layouts.app')
  
@section('content')
   <div class="container" style="min-height: 500px;margin-top:15px">      
        <div class="row content">
            <div class="col-sm-2"></div>
            <div class="col-sm-8 text-left"> 
                <div class="alert alert-success mt-3" id="success_msg" style="display: none"></div>
                <h3>Update Contact
                    <a href="{{route('contacts.list')}}" class="float-end btn btn-success" style="float:right; margin-right: 10px;">Back</a>
                </h3>
                <hr>
                <div  class="col-sm-12">
                   <form id="contactForm" method="POST" action="" enctype="multipart/form-data"> 
                        @csrf                     
                            <div class="form-group mb-2">
                                <label>Name</label>
                                <input type="text" name="name" value="{{$contact->name}}"  class="form-control">
                                <input type="hidden" name="contact_id" value="{{$contact->id}}">
                            </div> 
                            <div class="form-group mb-2">
                                <label>Email</label>
                                <input type="text" name="email"  value="{{$contact->email}}" class="form-control">
                            </div> 
                            <div class="form-group mb-2">
                                <label>Phone</label>
                                <input type="text" name="phone"  value="{{$contact->phone}}" class="form-control">
                            </div>
                            <div class="form-group mb-2">
                                <label>Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" @if($contact->gender == 'male') checked @endif id="inlineRadio1" value="male">
                                    <label class="form-check-label" for="inlineRadio1">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" @if($contact->gender == 'female')checked @endif id="inlineRadio2" value="female">
                                    <label class="form-check-label" for="inlineRadio2">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" @if($contact->gender == 'no_answer')checked @endif id="inlineRadio3" value="no_answer">
                                    <label class="form-check-label" for="inlineRadio3">Don't want to answer</label>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label>Profile Image</label>
                                <input type="file" name="profile_img" id="profile_img" accept="image/*" class="form-control">
                                <div class="img_prev mt-3 mb-3">
                                    <img src="{{asset('assets/images/contacts/'.$contact->profile_img)}}" id="prevImg" width="100px"></div> 
                                <input type="hidden" name="old_profile_img" value="{{$contact->profile_img}}">
                            </div> 
                            <div class="form-group mb-3">
                                <label>Additional Documents</label>
                                <input type="file" name="additional_doc" accept="application/pdf, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="form-control"> 
                                <a href="{{asset('assets/images/contacts/'.$contact->additional_doc)}}" download="">{{$contact->additional_doc}}</a>
                                <input type="hidden" name="old_additional_doc" value="{{$contact->additional_doc}}">
                            </div> 
                            <hr>
                            <h5> Custom Fields <button class="btn btn-primary btn-sm float-end" type="button" onclick="add_custom_fields()"><i class="fa fa-plus"></i></button>
                            </h5> 
                            <div class="custom_field_data">
                                @php 
                                    $additional_field_value = ($contact->additional_field_value)?json_decode($contact->additional_field_value,true):array();  
                                    $k=1;
                                @endphp
                                    @if(!empty($additional_field_value))
                                        @foreach($additional_field_value as $key=>$val) 
                                            <div class="form-group mb-3 row" id="rmRow{{$k}}">
                                                <div class="col-sm-5"> 
                                                    <label>Additional Field Name</label>
                                                    <input type="text" name="additional_field_name[]" value="{{$key}}" class="form-control">
                                                </div>
                                                <div class="col-sm-5"> 
                                                    <label>Additional Field Value</label>
                                                    <input type="text" name="additional_field_value[]" value="{{(is_array($val))?implode(',',$val):$val}}" class="form-control">
                                                </div>
                                                <div class="col-sm-2"> 
                                                    <label>&nbsp;</label><i class="fa fa-trash del_icon" onclick="removeRow({{$k}})"></i>
                                                </div>
                                            </div>
                                            @php $k++; @endphp
                                        @endforeach

                                    @endif 
                            </div>
                            <hr>
                            <div class="form-group mb-2 mt-3"> 
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="{{route('contacts.list')}}" type="button" class="btn btn-secondary">Cancel</a>
                            </div>   
                     </form>
                </div>
            </div>
        </div>
    </div>
 
@endsection
 @push('js')
<script>
    $(document).ready(function() {
        $("#contactForm").validate({
            rules: {
                name: {
                    required: true,   
                }, 
                email: {
                    required: true,
                    email: true
                },
                phone: {
                    required: true,
                    minlength: 10
                },
                gender: {
                    required: true,   
                }, 
                "additional_filed_name[]": {
                    required: true,   
                },
                "additional_field_value[]": {
                    required: true,   
                },
            },
            messages: {
                name: "Please enter name",
                email: "Please enter a valid email address",
                phone: {
                    required: "Please enter phone",
                    minlength: "Your phone must be 10 characters long"
                },
                gender: "Please select gender",
                profile_img: "Please select profile image",
                "additional_field_name[]": "Please enter field name",
                "additional_field_value[]": "Please enter field value",
            }
        });
    }); 

    function add_custom_fields(){
        var content = ''; 
        let x = Math.floor((Math.random() * 10000) + 1);
        content+='<div class="form-group mb-3 row" id="rmRow'+x+'"><div class="col-sm-5"> <label>Additional Field Name</label><input type="text" name="additional_field_name[]"  class="form-control"></div><div class="col-sm-5"> <label>Additional Field Value</label><input type="text" name="additional_field_value[]"  class="form-control"></div><div class="col-sm-2"> <label>&nbsp;</label><i class="fa fa-trash del_icon" onclick="removeRow('+x+')"></i></div></div>';
        $(".custom_field_data").append(content);
    }

    function removeRow(id){
        $("#rmRow"+id).remove();
    }

    $("#contactForm").on('submit',function(e){
        e.preventDefault();
        if($(this).valid){
            let formData = new FormData(this); 
            $.ajax({
                url: "{{route('contacts.store')}}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    $("#success_msg").html('Contact saved successfully');
                    $("#success_msg").show();
                    // setTimeout(function() {
                    //    window.location.href = '{{route('contacts.list')}}';
                    // }, 2000); 
                },
                error: function (err) {
                    toastr.error('Validation failed');
                }
            });
        }
    })


     $('#profile_img').on('change', function () {

        const file = this.files[0];
        const preview = $('#prevImg');

        if (!file) {
            preview.hide();
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];

        if (!allowedTypes.includes(file.type)) {
            alert('Only JPG, JPEG, or GIF images are allowed.');
            this.value = '';        // reset file input
            preview.hide();
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.attr('src', e.target.result).show();
        };

        reader.readAsDataURL(file);
    });

</script>

@endpush