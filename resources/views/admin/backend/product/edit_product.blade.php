@extends('admin.admin_dashboard')
@section('admin')

<script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>


                    <div class="page-content">
                    <div class="container-fluid">

                        
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Edit Product</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Client</a></li>
                                            <li class="breadcrumb-item active">Edit Product</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        

                        <div class="row">
                            <div class="col-xl-12 col-lg-12">

                               
                            <div class="card">
                                <div class="card-body p-4">
                                    <form action="{{ route('admin.product.update') }}" id="myForm" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $product->id }}">
                                        <div class="row">
                                            <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Category</label>

                                                        <select class="form-select" name="category_id">
                                                            <option>Select</option>
                                                            @foreach ($category as $cat)
                                                                <option value="{{ $cat->id  }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                                                            @endforeach
                                                        </select>


                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">City</label>
                                                        <select class="form-select" name="city_id">
                                                            <option>Select</option>
                                                            @foreach ($city as $item)
                                                                <option value="{{ $item->id  }}" {{ $item->id == $product->city_id ? 'selected' : '' }}>{{ $item->city_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>


                                            <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Menu</label>
                                                        <select class="form-select" name="menu_id">
                                                            <option selected="" disabled="" >Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}"{{ $item->id == $product->menu_id ? 'selected' : '' }}>{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>



                                        <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Client</label>
                                                        <select class="form-select" name="client_id">
                                                            <option selected="" disabled="" >Select</option>
                                                            @foreach ($client as $item)
                                                                <option value="{{ $item->id  }}"{{ $item->id == $product->client_id ? 'selected' : '' }}>{{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>




                                            <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Name</label>
                                                        {{-- <select class="form-select">
                                                            <option>Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}">{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <input type="text" name="name" class="form-control" value="{{ $product->name }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">price</label>
                                                        {{-- <select class="form-select">
                                                            <option>Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}">{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <input type="text" name="price" class="form-control" value="{{ $product->price }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-4 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Discount Price</label>
                                                        {{-- <select class="form-select">
                                                            <option>Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}">{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <input type="text" name="discount_price" class="form-control" value="{{ $product->discount_price }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Size</label>
                                                        {{-- <select class="form-select">
                                                            <option>Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}">{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <input type="text" name="size" class="form-control" value="{{ $product->size }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>


                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Product QTY</label>
                                                        {{-- <select class="form-select">
                                                            <option>Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}">{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <input type="text" name="qty" class="form-control" value="{{ $product->qty }}">
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>


                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <label for="example-text-input" class="form-label">Product Image</label>
                                                        {{-- <select class="form-select">
                                                            <option>Select</option>
                                                            @foreach ($menu as $item)
                                                                <option value="{{ $item->id  }}">{{ $item->menu_name }}</option>
                                                            @endforeach
                                                        </select> --}}
                                                        <input class="form-control" type="file" name="image" id="image" >
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>


                                            <div class="col-xl-6 col-md-6">
                                                <div>
                                                    <div class="form-group mb-3">
                                                        <img id="showImage" src="{{ asset($product->image) }}" alt="" class="p-1 rounded-circle bg-primary" width="110">

                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>

                                            <div class="form-check mt-4">
                                                        <input class="form-check-input" type="checkbox" name="best_seller" id="formCheck2" value="1" {{ $product->best_seller == 1 ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="formCheck2" >
                                                            Best Seller
                                                        </label>
                                            </div>

                                            <div class="form-check mt-4">
                                                        <input class="form-check-input" type="checkbox" id="formCheck2" name="most_popular" {{ $product->most_popular == 1 ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="formCheck2">
                                                            Most Popular
                                                        </label>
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

                </script>

                <script type="text/javascript">
                    $(document).ready(function (){
                        $('#myForm').validate({
                            rules: {
                                name: {
                                    required : true,
                                }, 
                                menu_id: {
                                    required: true,
                                }
                                
                            },
                            messages :{
                                name: {
                                    required : 'Please Enter Product Name',
                                }, 
                                menu_id: {
                                    required : 'Please select a menu',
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