<!-- Reply Box -->
<div class="reply-box">
    <form action="{{route('admin-contact-agent-post')}}" method="POST" class="eForm" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <input type="hidden" name="agent_id" value="{{$agent->id}}" required />
            <div class="col-12 mb-20">
                <label for="subject" class="form-label eForm-label"> {{get_phrase('Your subject')}} </label>
                <input type="subject" name="subject" class="form-control eForm-control" placeholder="{{get_phrase('Enter your subject')}}" required />
            </div>

            <div class="col-12">
                <label for="message" class="form-label eForm-label"> {{get_phrase('Message')}} </label>
                <textarea class="form-control eForm-control" id="inputTextarea" placeholder="{{get_phrase('Type your keyword')}}" name="message" id="message" required></textarea>
            </div>
            <button type="submit" class="btn-form ms-3 my-4">{{get_phrase('Submit')}}</button>
        </div>
    </form>
</div>
