<form action="{{ $formAction }}" method='POST'>
    {{ csrf_field() }}
    {{ method_field('DELETE') }}
    <div class="form-group text-center xs-pt-5">
        <button class="btn btn-danger" type="submit">Delete</button>
    </div>
</form>
