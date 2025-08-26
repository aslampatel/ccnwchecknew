<div id="{{ $modalId }}" tabindex="-1" role="dialog" style="" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="glyphicon glyphicon-remove"></span></button>
                <h4 class="modal-title" id="gridSystemModalLabel">{{ $modalHeader }}</h4>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <h3>{{ $confirmationText }}</h3>

                    <!-- Form action is added dynamically using javascript -->
                    <form class="mod-form" action="{{ route('') }}" method="POST">
                        {{ csrf_field() }}
                        {{ $methodField }}

                        <button type="button" data-dismiss="modal" class="btn btn-space btn-default">No, thanks!</button>
                        <button type="submit" class="btn btn-space {{ $btnClass }}">{{ $submit }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
