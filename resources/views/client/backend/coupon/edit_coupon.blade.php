@extends('client.client_dashboard')
@section('client')

<script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>


                    <div class="page-content">
                    <div class="container-fluid">

                        
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Edit Coupon</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Client</a></li>
                                            <li class="breadcrumb-item active">Edit Coupon</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        

                        <div class="row">
                            <div class="col-xl-12 col-lg-12">

                               
                            <div class="card">
                                <div class="card-body p-4">
                                    <form action="{{ route('coupon.update') }}" id="myForm" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $coupon->id }}">
                                        <div class="row">

                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Coupon Name</label>
                                                       
                                                        <input type="text" name="coupon_name" class="form-control" value="{{ $coupon->coupon_name }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Coupon Description</label>
                                                       
                                                        <input type="text" name="coupon_desc" class="form-control" value="{{ $coupon->coupon_desc }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Discount</label>
                                                       
                                                        <input type="text" name="discount" class="form-control" value="{{ $coupon->discount }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Validity</label>
                                                       
                                                        <input type="date" name="validity" class="form-control" min="{{ Carbon\Carbon::now()->format('Y-m-d') }}" value="{{ $coupon->validity }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">Save Changes</button>
                                            </div>


                                          

                                         
                                        </div>

                                    </form>
                                    </div>

                               
                                </div>
                            
                                </div>
                           
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container-fluid -->
                </div>

                {{-- <script type="text/javascript">

                    $(document).ready(function(){
                        $("#image").change(function(e){
                            var reader = new FileReader();
                            reader.onload = function(e){
                                $("#showImage").attr('src',e.target.result);
                            }
                            reader.readAsDataURL(e.target.files['0']);

                        })
                    })

                </script> --}}

                <script type="text/javascript">
                    $(document).ready(function (){
                        $('#myForm').validate({
                            rules: {
                                category_name: {
                                    required : true,
                                }, 
                                image: {
                                    required : true,
                                }, 
                                
                            },
                            messages :{
                                category_name: {
                                    required : 'Please Enter Category Name',
                                }, 
                                image: {
                                    required : 'Please select Category Image',
                                }, 
                                

                            },
                            errorElement : 'span', 
                            errorPlacement: function (error,element) {
                                error.addClass('invalid-feedback');
                                element.closest('.form-group').append(error);
                            },
                            highlight : function(element, errorClass, validClass){
                                $(element).addClass('is-invalid');
                            },
                            unhighlight : function(element, errorClass, validClass){
                                $(element).removeClass('is-invalid');
                            },
                        });
                    });
                    
                </script>


@endsection