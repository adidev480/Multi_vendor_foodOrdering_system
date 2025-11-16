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
                                    <h4 class="mb-sm-0 font-size-18">Add gallery</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Client</a></li>
                                            <li class="breadcrumb-item active">Add Gallery</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        

                        <div class="row">
                            <div class="col-xl-9 col-lg-8">

                               
                            <div class="card">
                                <div class="card-body p-4">
                                    <form action="{{ route('gallery.store') }}" id="myForm" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            

                                            <div class="col-lg-6">
                                                <div class="mt-3 mt-lg-0">

                                                    <div class="mb-3">
                                                        <label for="example-text-input" class="form-label">Gallery Image</label>
                                                        <input class="form-control" type="file" name="gallery_img[]" id="multiImg" multiple>
                                                    </div>

                                                    <div class="row" id="preview_img"></div>


                                                    <div class="mt-4">
                                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save Changes</button>
                                                    </div>






                                                    
                                                   
                                                </div>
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

                </script>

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
                    
                </script> --}}

<script> 
 
  $(document).ready(function(){
   $('#multiImg').on('change', function(){ //on file input change
      if (window.File && window.FileReader && window.FileList && window.Blob) //check File API supported browser
      {
          var data = $(this)[0].files; //this file data
           
          $.each(data, function(index, file){ //loop though each file
              if(/(\.|\/)(gif|jpe?g|png|webp)$/i.test(file.type)){ //check supported file type
                  var fRead = new FileReader(); //new filereader
                  fRead.onload = (function(file){ //trigger function on successful read
                  return function(e) {
                      var img = $('<img/>').addClass('thumb').attr('src', e.target.result) .width(100)
                  .height(80); //create image element 
                      $('#preview_img').append(img); //append image to output element
                  };
                  })(file);
                  fRead.readAsDataURL(file); //URL representing the file's data.
              }
          });
           
      }else{
          alert("Your browser doesn't support File API!"); //if File API is absent
      }
   });
  });
   
  </script>




@endsection