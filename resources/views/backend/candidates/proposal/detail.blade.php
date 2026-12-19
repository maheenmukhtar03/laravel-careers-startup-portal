@extends('backend.layouts.app-master')

@section('content')

<div class="bg-light p-4 rounded">
        <h2>Candidate Proposal</h2>
        

        <div class="row mb-3">
        <label for="first_name" class="col-sm-3 col-form-label col-form-label-sm">Proposals</label>
            <div class="savedFiles col-sm-9">
                @if($candidateProposals)
                    @foreach($candidateProposals as $candidateProposal)
                   
                        <div class="document-boxes"  data-id="{{Arr::get($candidateProposal,'id')}}">
                            <div class="doc-icon">
                                @if(Helper::isFileExtensionForIcon(Arr::get($candidateProposal,'file')))
                                <img class="center" src="{{asset(config('constants.files.filetypes'))}}/{{Helper::isFileExtensionForIcon(Arr::get($candidateProposal,'file'))}}" >
                                @else
                                    <img class="center" src="{{asset(config('constants.files.douments'))}}/thumbnail/{{Arr::get($candidateProposal,'file')}}" >
                                @endif
                            </div>
                            <div class="action-btns">
                                <a class="deleteButton" onclick="return confirm('Do you wish to remove?')" href="{{ route('document.delete',Arr::get($candidateProposal, 'id'))}}"><i class="fa fa-trash"></i></a>
                                <a class="downloadFile" data-filepath="{{asset(config('constants.files.douments'))}}/{{Arr::get($candidateProposal,'file')}}"><i class="fa fa-download"></i></a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div> 
        </div>

        <div class="row mb-3">
            <label for="first_name" class="col-sm-3 col-form-label col-form-label-sm">Cover Letter</label>
            <div class="col-sm-9">
                <textarea id="" name="cover_letter" disabled rows="16" cols="50"  class="form-control">@if(old('cover_letter')){{old('cover_letter')}}@elseif(empty(old('cover_letter')) && old('_token')) {{''}}@else{{Arr::get($candidateIdeasCoverLetter, 'cover_letter')}}@endif</textarea>
            </div>
        </div>
</div>

<script>
    
    //downloadFile
    $(document).on('click', '.downloadFile', function (e) {
        e.preventDefault();  //stop the browser from following

        var filepath = $(this).attr('data-filepath');
        window.open(filepath , '_blank');
    });

</script>
@endsection