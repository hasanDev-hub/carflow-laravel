<style>
    .outline {
        background-color: transparent !important;
        border: 1px solid #007BFF;
        color: #000;
    }
    .outline:hover {
        color: #000;
    }
    .modal-header {
        display: none;
    }
</style>
<div class="text-center">
    <h4 class="text-dark mb-2"> {{get_phrase('Are you sure!!')}} </h4>
    <p class="mb-3"> {{get_phrase('If you want to cancell the Subscription. Please confirm')}} </p>
    <div class="d-flex juctify-content-center">
        <div class="p-3"></div>
        <a href="javascript:void(0)" class="packageSubs_btn outline" data-bs-dismiss="modal" aria-label="Close"> {{get_phrase('Cancel')}} </a>
        <div class="p-3"></div>
        <a href="{{route('cancel-subscription',['id'=>$id])}}" class="packageSubs_btn"> {{get_phrase('Confirm')}} </a>
        <div class="p-3"></div>
    </div>
</div>
