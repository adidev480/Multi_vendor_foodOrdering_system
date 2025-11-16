@extends('admin.admin_dashboard')
@section('admin')
<script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>
                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">All Banner</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal">Add Banner</button>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">

                                    <div class="card-body">
        
                                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                                            <thead>


                                            <tr>
                                                <th>Sl.no</th>
                                                <th>Banner Image</th>
                                                <th>Banner URL</th>
                                                <th>Action</th>
                                              
                                            </tr>
                                            </thead>
        
        
                                            <tbody>

                                            @foreach ( $banner as $key => $item)
                                                
                                              
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td><image src="{{ asset($item->image) }}" alt="" style="width:70px;height:40px;"></td>
                                                <td>{{ $item->url }}</td>
                                                
                                                <td>
                                                    <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myEdit"  id="{{ $item->id }}" onclick="editBanner(this.id)">Edit </button>
                                                    {{-- <a href="{{ route('edit.category', $item->id) }}" type="button" class="btn btn-info waves-effect waves-light">Edit</a> --}}
                                                    <a href="{{ route('delete.banner', $item->id) }}" id="delete" type="button" class="btn btn-danger waves-effect waves-light">Delete</a>
                                                </td>
                                                
                                            </tr>

                                            @endforeach  
                                            </tbody>
                                        </table>
        
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row --> 
         
                       
                    </div> <!-- container-fluid -->
                </div>


                                            <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" data-bs-scroll="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="myModalLabel">Add Banner</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{ route('banner.store') }}" id="myForm" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div>
                                                                            <div class="form-group mb-3">
                                                                                <label for="example-text-input" class="form-label">Banner URL</label>
                                                                                <input class="form-control" type="text" name="url" id="example-text-input">
                                                                            </div>

                                                                            <div class="form-group mb-3">
                                                                                <label for="image" class="form-label">Banner Image</label>
                                                                                <input class="form-control" type="file" name="image" id="image">
                                                                            </div>

                                                                            <div class="form-group mb-3">
                                                                                <img id="showImage" src="{{ url('uploads/no_image.jpg') }}" alt="" class="p-1 rounded-circle bg-primary" width="110">

                                                                            </div>




                                                                        
                                                                            
                                                                        </div>
                                                                    </div>

                                                                
                                                                </div>

                                                           
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                                                        </div>

                                                         </form>


                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div><!-- /.modal -->     
                                            
                                            <!-- Edit Modal -->
                                            <div id="myEdit" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" data-bs-scroll="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="myModalLabel">Edit Banner</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="{{ route('banner.update') }}" id="myForm" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <input type="hidden" name="banner_id" id="banner_id">
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div>
                                                                            <div class="form-group mb-3">
                                                                                <label for="example-text-input" class="form-label">Banner URL</label>
                                                                                <input class="form-control" type="text" name="url" id="banner_url">
                                                                            </div>

                                                                            <div class="form-group mb-3">
                                                                                <label for="image" class="form-label">Banner Image</label>
                                                                                <input class="form-control" type="file" name="image" id="bannerimage">
                                                                            </div>

                                                                            <div class="form-group mb-3">
                                                                                <img id="bannerImage" src="" alt="" class="p-1 rounded-circle bg-primary" width="110">

                                                                            </div>




                                                                        
                                                                            
                                                                        </div>
                                                                    </div>

                                                                
                                                                </div>

                                                           
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                                                        </div>

                                                         </form>


                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div><!-- /.modal -->   


                                            
                           


                <script type="text/javascript">

                    $(document).ready(function(){
                        $("#image").change(function(e){
                            var reader = new FileReader();
                            reader.onload = function(e){
                                $("#showImage").attr('src',e.target.result);
                            }
                            reader.readAsDataURL(e.target.files['0']);

                        })
                    })


                    $(document).ready(function(){
                        $("#bannerimage").change(function(e){
                            var reader = new FileReader();
                            reader.onload = function(e){
                                $("#bannerImage").attr('src',e.target.result);
                            }
                            reader.readAsDataURL(e.target.files['0']);

                        })
                    })


                
                    function editBanner(id){
                        $.ajax({
                            type: 'GET',
                            url: '/edit/banner/'+id,
                            dataType: 'json',
                            success:function(data){
                                $("#banner_url").val(data.url);
                                $("#bannerImage").attr('src',data.image);
                                $("#banner_id").val(data.id);
                                

                                                  }
                                })
                        }
                    </script>


@endsection