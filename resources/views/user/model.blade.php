<!-- Madal Feature -->
<div class="modal fade ct-entry-modal" id="ajax-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title ajax-title" id="staticBackdropLabel">  </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"> </div>
        </div>
    </div>
</div>
<!-- Madal Feature --> 

<!-- Delete Modal  -->
<div class="modal fade ct-entry-modal eModal" id="delete-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="icon icon-confirm">
                    <svg class="svg-inline--fa fa-exclamation" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="exclamation" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" data-fa-i2svg=""><path fill="currentColor" d="M96 64c0-17.7-14.3-32-32-32S32 46.3 32 64V320c0 17.7 14.3 32 32 32s32-14.3 32-32V64zM64 480c22.1 0 40-17.9 40-40s-17.9-40-40-40s-40 17.9-40 40s17.9 40 40 40z"></path></svg>
                  </div>
                  <p class="title">{{get_phrase('Are you sure?')}}</p>
                  <p class="focus-text">{{get_phrase("You won't able to revert this!")}}</p>
                  <div class="confirmBtn">
                      <button type="button" class="eBtn eBtn-red" data-bs-dismiss="modal">
                          {{get_phrase('Cancel')}}
                        </button>
                        <a href="javascript:void(0)" type="button" id="delete-link" class="eBtn eBtn-green">
                          {{get_phrase('Yes')}}
                        </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Delete Modal  -->

<script>
    "use strict";
    function show_ajax_modal(url, title) {
        $("#ajax-modal").modal("show");
        $.ajax({
            url: url,
            success: function (result) {
                $("#ajax-modal .modal-body").html(result);
                $(".ajax-title").html(title);
            },
        });
    }
    function ajax_delete_modal(url) {
        $("#delete-modal").modal("show");
        $("#delete-link").attr("href", url);
    }

</script>