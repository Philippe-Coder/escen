<div class="modal fade modal-animate" id="title-show-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="modal-body">
                    <form action="{{ route('titles.store') }}" id="title-form" method="post">
                        @csrf
                        <div class="form-group">
                            <x-forms.label :content="__('Name')" for="title" required="0" />
                            <input type="text" class="form-control" name="name" id="name" value=""
                                required autofocus>
                        </div>
                        <div class="form-group">
                            <x-forms.label :content="__('Creation date')" for="date" required="0" />
                            <input type="text" class="form-control" name="date" id="date" value=""
                                required autofocus>
                        </div>
                    </form>

                    <div class="accordion card" id="accordionExample">
                       
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary shadow-2"
                    onclick="document.getElementById('title-form').submit();">@lang('Enregistrer')
                </button>
            </div>
        </div>
    </div>
</div>
