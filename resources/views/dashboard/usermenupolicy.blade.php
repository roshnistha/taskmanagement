@extends('system.layout')
@section('main-content')
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="m-y-0">User Menu Policy For :: {{ $user->name }}</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <form class="form-horizontal" method="post" action="{{url('/')
                    }}/dashboard/usertype/{{$route}}">
                        {{ csrf_field() }}
                        <input type="hidden" name="user_type_id" value="{{$service_type_id}}" class="form-control"/>
                        <div class="form-group">
                            <div class="">
                                @foreach($data as $servicefield)
                                    <span class="col-md-2 col-md-offset-1">
                                            <?php
                                        $checked = (in_array($servicefield->id, $plot))
                                            ?'checked':'';
                                        $active = (in_array($servicefield->id, $plot))
                                            ?'active':'';
                                        ?>
                                            <label class="custom-control custom-control-primary custom-checkbox
                                            <?php echo $active; ?>">
                                            <input class="custom-control-input" type="checkbox"
                                                   name="menu_id[]" value="{{$servicefield->id}}"
                                            <?php echo
                                            $checked; ?>>
                                                <span class="custom-control-indicator"></span>
                                            <span class="custom-control-label">{{$servicefield->menu_name}}</span>
                                    </label>
                                    </span>
                                @endforeach

                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-2 col-md-offset-1">
                                <button type="submit" class="btn btn-success">Use Fields</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
