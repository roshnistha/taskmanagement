@extends('system.layout')
@section('main-content')

    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h3>Comment Task</h3>
                </div>
                <div class="add-news">
                    <a href="{{ route('create') }}" class="btn btn-success btn-sm">List Task</a>
                </div>

            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_content"><br>
                            <h4>{{$task->title}}</h4>
                            <p>{!! $task->suggestion !!}</p>
                            <hr>
                            @if(!empty($task_comment_listing) && is_array($task_comment_listing))
                                @foreach($task_comment_listing as $comment)

                                    <p id="{{ $comment[0] }}"> {{ $comment[1] }}</p>
                                    <div>
                                        <?php
                                        if(is_array($comment[2]) && count($comment[2]) > 0):
                                        ?>
                                        @foreach($comment[2] as $the_child_comment)
                                            <p class="ml30">{{ $the_child_comment['description']
                                                        }}</p>
                                        @endforeach

                                        <a href="#" class="replyButton ml30">Reply</a>

                                        <?php else: ?>

                                        <a href="#" class="replyButton">Reply</a>

                                        <?php endif; ?>
                                        <form class="replyForm ml30" method="get"
                                              action="{{ route('store-comment') }}">
                                            <div class="form-group">
                                                <input type="hidden" name="task_id" value="{{ $task->id }}">
                                                <input type="hidden" name="comment_parent_id"
                                                       value="{{ $comment[0] }}">
                                                <label for="coment">Comment</label>
                                                <textarea class="form-control" name="description"
                                                          rows="3"></textarea>
                                            </div>
                                            <button type="submit">Comment</button>
                                        </form>
                                    </div>
                                @endforeach
                            @endif
                            <form class="commentForm" method="get" action="{{ route('store-comment') }}">
                                <div class="form-group">
                                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                                    <label for="comment">Comment</label>
                                    <textarea class="form-control" name="description"
                                              rows="3"></textarea>
                                </div>
                                <button type="submit">Comment</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
@endsection
@section('reply-script')
    <script>
        $('.replyButton').click(function (ev) {
            ev.preventDefault();
            var this_index = $('.replyButton').index($(this));
            // console.log(this_index);
            // return false;
            $('.replyForm:eq(' + this_index + ')').toggle();
        })
    </script>

@endsection
