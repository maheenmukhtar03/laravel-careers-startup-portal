@extends('frontend.layouts.app-master')
@section('title', 'For Startups')
@section('content')


<div class="card">
  <div class="card-body">

    <form class="form-horizontal" action="{{ route('submit.proposal') }}" method="Post" autocomplete="off" enctype="multipart/form-data" id="proposalForm">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <input type="hidden" id="selected" name="selected" value="proposal" />
        
        <div class="row mb-3"></div>

        <div class="row mb-3">
            <label for="first_name" class="col-sm-3 col-form-label col-form-label-sm"></label>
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
                                <a class="deleteButton" onclick="return confirm('Do you wish to remove?')" href="{{ route('proposal.delete',Arr::get($candidateProposal, 'id'))}}"><i class="fa fa-trash"></i></a>
                                <a class="downloadFile" data-filepath="{{asset(config('constants.files.douments'))}}/{{Arr::get($candidateProposal,'file')}}"><i class="fa fa-download"></i></a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div> 
        </div>

        <div class="row mb-3" >
            <label for="first_name" class="col-sm-3 col-form-label col-form-label-sm">Proposals<span class="text-danger"> * </span><small><span class="text-danger">(Maximum {{ config('constants.max_files')}}) </span></small></label>
            @if($candidateProposalsCount < config('constants.max_files'))
            
                <div class="col-sm-9" id='proposalDiv'>
                    <input class="form-control form-control-sm" name="attachment[]" type="file" id="proposal" multiple />
                    @if ($errors->has('attachment'))
                        <span class="text-danger text-left">{{ $errors->first('attachment') }}</span>
                    @endif
                    <div class="text-danger"  id="proposal-error"   style="display:block"></div>
                </div>
           
            @endif
        </div>
 
        <div class="row mb-3">
            <label for="first_name" class="col-sm-3 col-form-label col-form-label-sm">Cover Letter<span class="text-danger"> * </span></label>
            <div class="col-sm-9">
                <textarea id="" name="cover_letter" rows="4" cols="50"  class="form-control">@if(old('cover_letter')){{old('cover_letter')}}@elseif(empty(old('cover_letter')) && old('_token')) {{''}}@else{{Arr::get($candidateIdeasCoverLetter, 'cover_letter')}}@endif</textarea>
                @if ($errors->has('cover_letter'))
                    <span class="text-danger text-left">{{ $errors->first('cover_letter') }}</span>
                @endif
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-10 offset-sm-2">
                <div class="text-end">
                    <button type="submit" id="submitProposal" class="btn btn-primary" value="Save & Continue">Submit</button>  
                </div>
            </div>
        </div>

    </form>

  </div>

</div>

<script>
    
    var maxFiles = "{{config('constants.max_files')}}"; 
    $(document).on('click', '.remove-field', function () {

        if($(this).closest('.multi-field').find(".plusDiv").length==0){

            $(this).closest('.multi-field').remove();
        }
    });


    //downloadFile
    $(document).on('click', '.downloadFile', function (e) {
        e.preventDefault();  //stop the browser from following

        var filepath = $(this).attr('data-filepath');
        window.open(filepath , '_blank');
    });


    $(document).ready(function (e) {


$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
});

var isFileUploadOnly = false;
$("#proposal").on("change", function() {
    isFileUploadOnly = true;
    $("#proposalForm").submit();
});


$("#submitProposal").on("click", function() {
    isFileUploadOnly = false;
});

//$('#portfolioFilesForm').submit(function(e) {
$('#proposalForm').on('submit',(function(e) {    
    
    if(isFileUploadOnly)
    {
        $(".loader").addClass("show");
        e.preventDefault();
            var selectedFile = $('#selected').val();            

            var formData = new FormData(this);
                let TotalFiles = $("#"+selectedFile)[0].files.length; //Total files
                let files = $("#"+selectedFile)[0];
                for (let i = 0; i < TotalFiles; i++) {
                    formData.append('files' + i, files.files[i]);
                }
                formData.append('TotalFiles', TotalFiles);
  
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('selected', selectedFile);

        $('#proposal-error').hide();
        $('#proposal-error').html('');

        $.ajax({
            type:'POST',
            url: "{{ route('upload.proposal') }}",//$(this).attr('action'),
            data: formData,
            cache:false,
            contentType: false,
            processData: false,
            dataType: 'json',
            success:function(data)
            { 
                $(".loader").removeClass("show");

            if(data.errors)
            {
                jQuery.each(data.errors, function(key, value)
                {
                    console.log(value);
                    $('#proposal-error').show();
                    $('#proposal-error').append('<li>'+value+'</li>');
                });
            }else{
            
                if(data)
                {
                    $.each(data, function(i, obj)
                    {
                        obj.url = obj.url.replace('document-delete', 'proposal-delete');

                        $(".savedFiles").last().append('<div class="document-boxes" data-id="'+obj.idh+'"><div class="doc-icon"><img class="center" src="'+obj.diaplay_image_path+'" ></div><div class="action-btns"><a class="deleteButton" onclick="return confirm(\'Do you wish to remove?\')" href="'+obj.url+'"><i class="fa fa-trash"></i></a><a class="downloadFile" data-filepath="'+obj.file_path+'"><i class="fa fa-download"></i></a></div></div>');
                    }); 

                    if( maxFiles == $('.document-boxes').length)
                    {
                        $('#proposalDiv').remove();
                    }

                }
            }
            
        },
        error: function(data){
            $(".loader").removeClass("show");
            $('#proposal-error').show();
            $('#proposal-error').html('Unable to process request. Please refresh the page and try again!!');
            
        }
        });

        $('#proposal').val('');

        

    }else{
        return true;
    }
   


}));

});


</script>

@endsection