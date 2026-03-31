<div class="reply-box mt-0">
    <form action="{{route('email-reply',['id'=>$client_id])}}" method="POST" class="eForm" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-12 mb-20">
                <label for="subject" class="form-label eForm-label"> {{get_phrase('Subject')}} </label>
                <input type="text" name="subject" id="subject" class="form-control eForm-control" placeholder="{{get_phrase('Subject')}}" required>
            </div>
            <div class="col-12">
                <label for="message" class="form-label eForm-label"> {{get_phrase('Message')}} </label>
                <textarea class="form-control eForm-control" id="inputTextarea" placeholder="{{get_phrase('Type your message')}}" name="message" id="message" required></textarea>
            </div>
            <button type="submit" class="eBtn"> {{get_phrase('Send')}} </a>
        </div>
    </form>
</div>