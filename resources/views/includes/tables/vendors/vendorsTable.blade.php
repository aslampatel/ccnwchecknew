<vendor-index :can-update="{{ json_encode(auth()->user()->can('modify', App\Models\Vendor::class)) }}"></vendor-index>

@section('scripts')
<script>
    function openMcr(initial_vendor) {
        const event = new CustomEvent('open-historical-mcr', {detail : {vendor_id: initial_vendor}});
        window.dispatchEvent(event);
    }

    function openForecast(initial_vendor) {
        const event = new CustomEvent('open-forecast', {detail : {vendor_id: initial_vendor}});
        window.dispatchEvent(event);
    }


    function open_information(initial_vendor){
        const event = new CustomEvent('open-information', {detail : {vendor_id: initial_vendor}});
        window.dispatchEvent(event);
    }
</script>
@endsection
