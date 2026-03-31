<div class="modal-header">
    <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Contact this Agent')}}</h1>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<!-- Reply Box -->
<div class="px-4">
    <div class="reply-box">
        <form action="{{route('contact-agent')}}" method="POST" class="eForm" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <input type="hidden" name="agent_id" value="{{$agent_id}}" required>
                <div class="col-6 mb-20">
                    <label for="name" class="form-label eForm-label">{{get_phrase('Your name')}}</label>
                    <input type="text" class="form-control eForm-control" name="name" id="name" placeholder="{{get_phrase('Enter your full name')}}" required>
                </div>
                <div class="col-6 mb-20">
                    <label for="phone" class="form-label eForm-label"> {{get_phrase('Your Phone Number ( Optional )')}} </label>
                    <input type="text" name="phone" id="phone" class="form-control eForm-control" placeholder="{{get_phrase('(000)+7865785 998')}}" required>
                </div>
                <div class="col-6 mb-20">
                    <label for="subject" class="form-label eForm-label"> {{get_phrase('Your subject')}} </label>
                    <input type="subject" name="subject" class="form-control eForm-control" placeholder="{{get_phrase('Enter your subject')}}" required>
                </div>
                
                <div class="col-12">
                    <label for="message" class="form-label eForm-label"> {{get_phrase('Message')}} </label>
                    <textarea class="form-control eForm-control" id="inputTextarea" placeholder="{{get_phrase('Type your keyword')}}" name="message" id="message" required></textarea>
                </div>
                <button type="submit" class="eBtn mb-5"> {{get_phrase('Submit')}} </button>
            </div>
        </form>
    </div>
</div>