@if(session()->has('status'))
    <div class="x_content bs-example-popovers">
     	<div class="alert alert-success alert-dismissible fade in" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            	<span aria-hidden="true">×</span>
            </button>
            <strong>{{session('status')}}</strong>
        </div>
    </div>

    @elseif(session()->has('error'))
        <div class="x_content bs-example-popovers">
            <div class="alert alert-danger alert-dismissible fade in" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                	<span aria-hidden="true">×</span>
                </button>
                <strong>{{session('error')}}</strong>
            </div>
        </div>
    @else
    {{''}}
@endif