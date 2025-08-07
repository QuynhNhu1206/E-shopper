<div class="col-sm-3">
    <div class="left-sidebar">
        <h2>Account</h2>
        <div class="panel-group category-products" id="accordian"><!--category-productsr-->


            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title"><a href="{{ url('/frontend/account/update') }}">account</a></h4>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a href="#my-product" data-toggle="collapse">
                            <span class="badge pull-right"><i class="fa fa-plus"></i></span>
                            My product</a>
                    </h4>

                </div>
                <div id="my-product" class="panel-collapse collapse">
                        <div class="panel-body">
                            <ul>
                                <li><a href="{{ url('/frontend/account/my-product') }}">My product</a></li>
                                <li><a href="{{ url('/frontend/account/add-product') }}">Add product</a></li>
                            </ul>
                        </div>
                    </div>
            </div>
        </div>


    </div>
</div>