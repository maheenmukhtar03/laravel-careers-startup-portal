@extends('frontend.layouts.app-master')
@section('title', 'Startup Induction')
@section('content')

<style>
    :root {
        --primary-color: #57a79e;
        --hover-color: rgb(100 197 186);
        --bg-light: #f8f9fa;
    }

    .form-section {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }

    .form-section-title h4 {
        color: #2c3e50;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 0.5rem;
        display: inline-block;
    }

    .form-control,
    .form-select {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.6rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(46, 204, 113, 0.25);
    }

    .btn-submit {
        background: var(--primary-color);
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background: var(--hover-color);
        transform: translateY(-1px);
    }

    .document-boxes {
        position: relative;
        cursor: pointer;
        background: white;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .document-boxes:hover {
        border-color: var(--primary-color);
    }



    .document-boxes .action-btns {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .document-boxes:hover .action-btns {
        opacity: 1;
    }

    .document-boxes .action-btns a i {
        color: #fff;
        background: var(--primary-color);
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .document-boxes .action-btns a i:hover {
        background: var(--hover-color);
        transform: scale(1.1);
    }

    .validation-message {
        font-size: 0.875rem;
        margin-top: 0.25rem;
        color: #dc3545;
    }

    label.upload-file {
        padding: 10px 10px 0px;
        border-radius: 20px;
        border: 1px dashed #CCC;
    }

    @media (max-width:1024px) {

        .ms-4.col-xxl-7.col-xl-11.col-lg-11.col-md-11,
        .ms-4.col-xxl-4.col-xl-11.col-lg-11.col-md-11 {
            margin-left: 0px !important;
            width: 100%;
        }

        .col-lg-12.d-flex.flex-wrap {
            flex-direction: column;
        }

        .col-xxl-6.col-xl-12.col-lg-12.col-md-12 {
            width: 100%;
        }

        .d-flex.flex-wrap.col-xxl-12.col-xl-12.col-lg-12.col-md-12 {
            gap: 20px;
        }

        .col-lg-12.d-flex.flex-wrap {
            margin-top: 20px;
        }
    }

    @media only screen and (max-width: 768px) {
        .page-content {
            padding: 1rem;
            margin: 1rem;
        }

        .form-section {
            padding: 1rem;
        }

        .btn-submit {
            width: 100%;
        }
    }
</style>
<style>
    .document-boxes {
        position: relative;
        cursor: pointer;
    }

    .savedFiles {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
        max-height: 300px;
        overflow-y: auto;
        padding: 15px 29px;
    }

    .file-attatchment-section .document-boxes img {
        margin-right: 0;
    }

    .savedFiles::-webkit-scrollbar {
        width: 5px;
        -webkit-box-shadow: inset 0 0 10px rgb(100 197 186);
        border-radius: 10px;
        /* background-color: #F5F5F5; */
    }

    /* Track */
    .savedFiles:-webkit-scrollbar-track {
        /* background: #f1f1f1; */
    }

    /* Handle */
    .savedFiles::-webkit-scrollbar-thumb {
        /* background: #fff; */
        background: #57a79e;
        border-radius: 10px;
    }

    /* Handle on hover */
    .savedFiles::-webkit-scrollbar-thumb:hover {
        background: rgb(100 197 186);
    }

    .document-boxes .action-btns {
        display: flex;
        justify-content: end;
        gap: 5px;
        align-self: end;
        margin-top: -20px;
        margin-right: -10px;
        position: absolute;
        top: 0;
        z-index: 1;
        right: 0;
    }

    .document-boxes .action-btns a i {
        color: #6c757d;
        background: #fff;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        border: 2px solid #6c757d;
        border-radius: 100%;
        text-align: center;
        justify-content: center;
        font-size: 12px;
    }

    .doc-icon {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @media only screen and (max-width: 600px) {
        .page-content {
            margin: -60px 20px 0 20px;
        }
    }
</style>
<!--Summer note -->
<link href="{!! url('assets/css/summernote/summernote-bs4.min.css') !!}" rel="stylesheet">
<script src="{!! url('assets/js/summernote/summernote-bs4.min.js') !!}"></script>
<script src="{!! url('assets/js/summernote/summernote-ext-rtl.js') !!}"></script>
<!--Summer note -->
<div class="container">
    <div class="card">
        <div class="card-body">
            <h2 class="header mb-4">Startup Induction</h2>
            <form class="form-horizontal" autocomplete="off" id="startupForm">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row mb-3">
                    <label for="name" class="col-sm-3 col-form-label"><b>Founder Name</b><span class="text-danger">
                            * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="name" id="Name"
                            placeholder="Name of the Founder" data-required="true" data-label="Founder Name" 
                            value="@if(old('name')){{old('name')}}@elseif(empty(old('name')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'name')}}@endif"/>
                        <div id="NameErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="email" class="col-sm-3 col-form-label"><b>Founder Email Address</b><span
                            class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="email" id="Email"
                            placeholder="Your Email Address" data-required="true" data-label="Founder Email Address"
                            value="@if(old('email')){{old('email')}}@elseif(empty(old('email')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'email')}}@endif"/>
                        <div id="EmailErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="phone" class="col-sm-3 col-form-label"><b>Founder Contact Number</b><span
                            class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="phone" id="Phone"
                            placeholder="Contact Number" maxlength="11" minlength="11" onkeypress="return isNumberKey(event)" data-required="true" data-label="Founder Contact Number"
                            value="@if(old('phone')){{old('phone')}}@elseif(empty(old('phone')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'phone')}}@endif"/>
                        <div id="PhoneErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="gender" class="col-sm-3 col-form-label">
                        <b>Founder Gender</b><span class="text-danger"> * </span>
                    </label>
                    <div class="col-sm-9">
                        <select class="form-control c-select" name="gender" id="Gender" data-required="true" data-label="Founder Gender">
                            <option value=''>Select Founder Gender</option>
                            @foreach ($genderOptions as $key => $value)
                                <option value="{{ $key }}"
                                    @if (old('gender') !== null)
                                        {{ old('gender') == $key ? 'selected' : '' }}
                                    @elseif (isset($proposal))
                                        {{ $proposal->gender == $key ? 'selected' : '' }}
                                    @endif>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        <div id="GenderErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="level_of_education" class="col-sm-3 col-form-label">
                        <b>Founder Level Of Education</b><span class="text-danger"> * </span>
                    </label>
                    <div class="col-sm-9">
                        <select class="form-control c-select" name="level_of_education" id="LevelOfEducation" data-required="true" data-label="Founder Level Of Education">
                            <option value=''>Select Founder Level Of Education</option>
                            @foreach ($levelOfEducation as $key => $value)
                                <option value="{{ $key }}"
                                    @if (old('level_of_education') !== null)
                                        {{ old('level_of_education') == $key ? 'selected' : '' }}
                                    @elseif (isset($proposal))
                                        {{ $proposal->level_of_education == $key ? 'selected' : '' }}
                                    @endif>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        <div id="LevelOfEducationErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>


                @php
                    // Get selected values from old input or from the DB
                    $selectedInstitutes = old('institute_name', explode(',', $proposal->institute_name ?? ''));
                @endphp

                <div class="row mb-3">
                    <label for="institute_name" class="col-sm-3 col-form-label">
                        <b>Founder Institute Name</b><span class="text-danger"> * </span>
                    </label>
                    <div class="col-sm-9">
                        <select name="institute_name[]" id="InstituteName" class="form-control select2" multiple data-required="true" data-label="Founder Institute Name">
                            @foreach ($institutes as $institute)
                                <option value="{{ $institute['id'] }}"
                                    {{ in_array($institute['id'], $selectedInstitutes) ? 'selected' : '' }}>
                                    {{ $institute['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <div id="InstituteNameErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="linkedin" class="col-sm-3 col-form-label"><b>LinkedIn</b></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="linkedin" id="linkedin"
                            placeholder="Founder Linkedin Profile"
                            value="@if(old('linkedin')){{old('linkedin')}}@elseif(empty(old('linkedin')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'linkedin')}}@endif"/>
                        <div id="LinkedinErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="startup_name" class="col-sm-3 col-form-label"><b>Startup Name</b><span
                            class="text-danger">
                            * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="startup_name" id="StartupName"
                            placeholder="Startup Name" data-required="true" data-label="Startup Name"
                            value="@if(old('startup_name')){{old('startup_name')}}@elseif(empty(old('startup_name')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'startup_name')}}@endif"/>
                        <div id="StartupNameErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="product_name" class="col-sm-3 col-form-label"><b>Product Name</b><span
                            class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="product_name" id="ProductName"
                            placeholder="Product Name" data-required="true" data-label="Product Name"
                            value="@if(old('product_name')){{old('product_name')}}@elseif(empty(old('product_name')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'product_name')}}@endif"/>
                        <div id="ProductNameErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="website" class="col-sm-3 col-form-label"><b>Website (URL)</b></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="website" id="website"
                            placeholder="Website (URL)"
                            value="@if(old('website')){{old('website')}}@elseif(empty(old('website')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'website')}}@endif"/>
                        <div id="WebsiteErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="vertical" class="col-sm-3 col-form-label">
                        <b>Vertical</b><span class="text-danger"> * </span>
                    </label>
                    <div class="col-sm-9">
                        <select class="form-control c-select" name="vertical" id="Vertical" data-required="true" data-label="Vertical">
                            <option value=''>Select Vertical</option>
                            @foreach ($vertical as $key => $value)
                                <option value="{{ $key }}"
                                    @if(old('vertical') !== null)
                                        {{ old('vertical') == $key ? 'selected' : '' }}
                                    @elseif(!empty($proposal) && $proposal->vertical == $key)
                                        selected
                                    @endif>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        <div id="VerticalErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>


                <div class="row mb-3" id="otherVerticalRow" style="display: none;">
                    <label for="other_vertical" class="col-sm-3 col-form-label"><b>If other, please
                            specify</b><span class="text-danger"> *
                        </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="other_vertical" id="OtherVertical"
                            placeholder="If other, please specify" data-required="true" data-label="Other Vertical"
                            value="@if(old('other_vertical')){{old('other_vertical')}}@elseif(empty(old('other_vertical')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'other_vertical')}}@endif"/>
                        <div id="OtherVerticalErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="founding_year" class="col-sm-3 col-form-label"><b>Founding Year</b><span
                            class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="founding_year" id="FoundingYear"
                            placeholder="Founding Year *" onkeypress="return isNumberKey(event)" maxlength="4" minlength="4" data-required="true" 
                            data-label="Founding Year" 
                            value="@if(old('founding_year')){{old('founding_year')}}@elseif(empty(old('founding_year')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'founding_year')}}@endif"/>
                        <div id="FoundingYearErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="current_stage" class="col-sm-3 col-form-label">
                        <b>Current Stage of the Startup</b><span class="text-danger"> * </span>
                    </label>
                    <div class="col-sm-9">
                        <select class="form-control c-select" name="current_stage" id="CurrentStage" data-required="true" data-label="Current Stage of the Startup">
                            <option value=''>Select Current Stage of the Startup</option>
                            @foreach ($stage as $key => $value)
                                <option value="{{ $key }}"
                                    @if(old('current_stage') !== null)
                                        {{ old('current_stage') == $key ? 'selected' : '' }}
                                    @elseif(!empty($proposal) && $proposal->current_stage == $key)
                                        selected
                                    @endif>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        <div id="CurrentStageErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="description" class="col-sm-3 col-form-label"><b>What Describes you the Best?</b><span
                            class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <textarea class="summernote" name="description" id="Description" data-required="true" data-label="Description">@if(old('description')){{old('description')}}@elseif(empty(old('description')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'description')}}@endif</textarea>
                        <div id="DescriptionErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="problem_statement" class="col-sm-3 col-form-label"><b>Problem Statement</b><span
                            class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <textarea class="summernote" name="problem_statement" id="ProblemStatement" data-required="true" data-label="Problem Statement">@if(old('problem_statement')){{old('problem_statement')}}@elseif(empty(old('problem_statement')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'problem_statement')}}@endif</textarea>
                        <div id="ProblemStatementErrorMsg" class="text-danger validation-message"
                            style="display:none"></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="solution_description" class="col-sm-3 col-form-label"><b>Briefly describe the solution
                            you are
                            providing</b><span class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <textarea class="summernote" name="solution_description" id="SolutionDescription" data-required="true" data-label="Solution Description">@if(old('solution_description')){{old('solution_description')}}@elseif(empty(old('solution_description')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'solution_description')}}@endif</textarea>
                        <div id="SolutionDescriptionErrorMsg" class="text-danger validation-message"
                            style="display:none"></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="revenue" class="col-sm-3 col-form-label"><b>Last 12 months revenue earned in PKR
                            (write 0 if none) </b><span class="text-danger"> * </span></label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="revenue" id="Revenue"
                            placeholder="Last 12 months revenue earned in PKR (write 0 if none)" data-required="true" data-label="Revenue" 
                            value="@if(old('revenue')){{old('revenue')}}@elseif(empty(old('revenue')) && old('_token')) {{''}}@else{{Arr::get($proposal, 'revenue')}}@endif"/>
                        <div id="RevenueErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                    </div>
                </div>


                <div class="row mb-3">
                    <label for="document" class="col-sm-3 col-form-label">
                        <b>Upload Relevant Files</b><span class="text-danger"> * </span>
                    </label>
                    <div class="col-sm-9" id='startupFileDiv'>
                        <input class="form-control" name="attachment[]" type="file" id="startup" multiple data-required="true" data-label="At least one file"/>
                        <small><span class="text-danger">Supported Files
                                ({{ config('constants.files_supported') }})</span></small>
                        <div id="startupErrorMsg" class="text-danger validation-message" style="display:none">
                        </div>
                        <div class="row mb-3 flex-column file-attatchment-section mx-auto">
                            <label for="first_name" class="col-form-label col-form-label-sm fw-bold"></label>
                            <div class="savedFiles" id="savedDocuments">
                                @if($documents)
                                    @foreach($documents as $document)
                                
                                        <div class="document-boxes"  data-id="{{Arr::get($document,'id')}}">
                                            <div class="doc-icon">
                                                @if(Helper::isFileExtensionForIcon(Arr::get($document,'file')))
                                                <img class="center" src="{{asset(config('constants.files.filetypes'))}}/{{Helper::isFileExtensionForIcon(Arr::get($document,'file'))}}" >
                                                @else
                                                    <img class="center" src="{{asset(config('constants.files.douments'))}}/thumbnail/{{Arr::get($document,'file')}}" >
                                                @endif
                                            </div>
                                            <div class="action-btns">
                                                <a class="deleteButton" onclick="return confirm('Do you wish to remove?')" href="{{ route('proposal.delete',Arr::get($document, 'id'))}}"><i class="fa fa-trash"></i></a>
                                                <a class="downloadFile" data-filepath="{{asset(config('constants.files.douments'))}}/{{Arr::get($document,'file')}}"><i class="fa fa-download"></i></a>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3 flex-column file-attatchment-section mx-auto d-none" id="uploading-files">
                        <label for="first_name" class="col-form-label col-form-label-sm fw-bold"></label>
                        <div class="savedFiles">
                        </div>
                    </div>
                    <div id="uploadProgress" style="display: none;">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 0%;" id="uploadProgressBar">
                                0%</div>
                        </div>
                    </div>
                </div>

                <!-- Disclaimer -->
                <div class="mb-3 form-check">
                    <input 
                        type="checkbox" 
                        class="form-check-input" 
                        name="declaration" 
                        id="Declaration"
                        data-required="true" 
                        data-label="Declaration"
                        @if(old('declaration') || (!empty($proposal) && $proposal->declaration))
                            checked
                        @endif/>
                    <label class="form-check-label" for="Declaration">
                        I confirm that all the above-provided information is accurate and true to the best of my
                        knowledge. I understand that the decision committee holds the right to accept or reject my
                        application, and I will abide by and accept their decision. <span class="text-danger">*</span>
                    </label>

                    <div id="DeclarationErrorMsg" class="text-danger validation-message" style="display:none">
                    </div>
                </div>
                
                <div class="text-danger" id="startupForm-error" style="display:block"></div>

                <button type="button" id="submitstartup" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function(e) {
        var options = {
            height: 160,
            placeholder: 'Start typing your text...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['ltr', 'rtl']],
                ['insert', ['link', 'picture', 'video', 'hr']],
                ['view', ['fullscreen', 'codeview']],
            ]
        };

        $('.summernote').summernote(options);
    });
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select Founder Education Institute",
            tags: true,
        });

        $(".select2").on("select2:unselecting", function(e) {
            $(this).data('state', 'unselecting');
        }).on("select2:open", function(e) {
            if ($(this).data('state') === 'unselecting') {
                $(this).removeData('state');
                $(this).select2('close');
            }
        });

        function toggleOtherField() {
            const selectedText = $('#Vertical option:selected').text().trim();

            if (selectedText === 'Other') {
                $('#otherVerticalRow').show();
            } else {
                $('#otherVerticalRow').hide();
                $('#OtherVertical').val('');
            }
        }

        $('#Vertical').on('change', toggleOtherField);
        toggleOtherField(); // On page load
    });

    var maxFiles = "{{ config('constants.max_files') }}";
    var maxFileSize = "{{ config('constants.max_file_size') }}";
    var mbMaxFileSize = maxFileSize / (1024 * 1024);
    var uploadedFilesCount = 0;
    var uploadedFilesSize = 0; // in MB


    var allowedFileTypes = "{{ config('constants.files_supported') }}".replace(/\s/g, '').split(','); 

    function checkUploadLimits() {
        if (uploadedFilesCount >= maxFiles || uploadedFilesSize >= maxFileSize) {
            $('#startupFileDiv').hide();
            $('#uploading-files').removeClass("d-none");
        } else {
            $('#startupFileDiv').show();
            $('#uploading-files').addClass("d-none");

        }
    }
    function validateStartupForm() {
        let isValid = true;
        let errorMessages = [];

        $('.validation-message').hide().html('');

        // ✅ First: Validate all inputs except file input
        $('[data-required]').each(function () {
            const $el = $(this);
            const id = $el.attr('id');

            // ❌ Skip file input here
            if (id === "startup") return;

            const val = String($el.val() ?? '').trim();
            const label = $el.data('label') || 'This field';
            const validationType = $el.data('validate');
            const errorSelector = `#${id}ErrorMsg`;

            const selectedVertical = $('#Vertical option:selected').text().trim();

            // 🧠 Only validate this field if vertical is "Other"
            if (id === 'OtherVertical') {
                const selectedVertical = $('#Vertical option:selected').text().trim();
                if (selectedVertical !== 'Other') {
                    return; // skip validation for this field
                }
            }

            if (!val) {
                const message = `${label} is required.`;
                $(errorSelector).html(message).show();
                errorMessages.push(message);
                isValid = false;
                return;
            }

            // Validation rules
            const rules = {
                email: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
                phone: v => /^[0-9]{10,15}$/.test(v),
                numeric: v => /^\d+(\.\d+)?$/.test(v),
                year: v => /^\d{4}$/.test(v) && +v <= new Date().getFullYear()
            };

            if (validationType && rules[validationType] && !rules[validationType](val)) {
                const messages = {
                    email: `Please enter a valid email address.`,
                    phone: `Please enter a valid contact number.`,
                    numeric: `Only numbers allowed.`,
                    year: `Please enter a valid year.`
                };
                const message = messages[validationType];
                $(errorSelector).html(message).show();
                errorMessages.push(message);
                isValid = false;
            }
        });

        // ✅ Then: Handle file input separately
        const uploadedFileBoxes = $('#savedDocuments .document-boxes').length;

        if (uploadedFileBoxes === 0) {
            const fileErrorMsg = $('#startup').data('label') || 'At least one file';
            $('#startupErrorMsg').html(`${fileErrorMsg} is required.`).show();
            isValid = false;
        } else {
            $('#startupErrorMsg').hide().html('');
        }

        return isValid;
    }




    $(document).ready(function(e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var isFileUploadOnly = false;
        $("#startup").on("change", function() {
            isFileUploadOnly = true;
            $("#startupForm").submit();
        });

        //startup Form Submit via ajax
        $("#submitstartup").on("click", function(e) {
            e.preventDefault();
            isFileUploadOnly = false;
            if (validateStartupForm()) 
            {
                $("#startupForm").submit();
            } 
        });

        //Upload file via ajax
        $('#startupForm').on('submit', (function(e) {
            if (isFileUploadOnly) {
                $(".loader").addClass("show");
                e.preventDefault();
                var selectedFile = $('#selected').val();
                var formData = new FormData(this);
                let fileInput = $("#startup")[0];
                let files = fileInput.files;
                let TotalFiles = files.length;

                // Check file limits BEFORE uploading
                let newFilesSizeMB = 0;
                for (let i = 0; i < TotalFiles; i++) {
                    newFilesSizeMB += files[i].size;
                }

                // Show progress bar
                $("#uploadProgressBar").css("width", 0 + "%").text(0 + "%");
                $('#uploadProgress').show();

                if ((uploadedFilesSize + newFilesSizeMB) > maxFileSize) {
                    $(".loader").removeClass("show");
                    $('#uploadProgress').hide();
                    $('#startupForm-error').show().html(
                        '<li>Total attachment size exceeds limit (' + mbMaxFileSize +
                        'MB).</li>');
                    $('#startup').val('');
                    checkUploadLimits();
                    return false;
                }

                if ((uploadedFilesCount + TotalFiles) > maxFiles) {
                    $(".loader").removeClass("show");
                    $('#uploadProgress').hide();
                    $('#startupForm-error').show().html('<li>You cannot upload more than ' +
                        maxFiles + ' files.</li>');
                    $('#startup').val('');
                    checkUploadLimits();
                    return false;
                }

                for (let i = 0; i < TotalFiles; i++) {
                    let file = files[i];
                    let fileExtension = file.name.split('.').pop().toLowerCase();

                    if (!allowedFileTypes.includes(fileExtension)) {
                        $(".loader").removeClass("show");
                        $('#uploadProgress').hide();
                        $('#startupForm-error').show().html(
                            '<li>Unsupported file type: ' + fileExtension + '. Allowed types are: ' + allowedFileTypes.join(', ') + '</li>'
                        );
                        $('#startup').val('');
                        checkUploadLimits();
                        return false;
                    }
                }

                for (let i = 0; i < TotalFiles; i++) {
                    formData.append('files' + i, files[i]);
                }
                formData.append('TotalFiles', TotalFiles);


                formData.append('_token', "{{ csrf_token() }}");
                formData.append('selected', selectedFile);

                $('#startupForm-error').hide();
                $('#startupForm-error').html('');

                $.ajax({
                    xhr: function() {
                        let xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                let percentComplete = Math.round((evt.loaded /
                                    evt.total) * 100);
                                $("#uploadProgressBar").css("width",
                                    percentComplete + "%").text(
                                    percentComplete + "%");
                            }
                        }, false);
                        return xhr;
                    },
                    type: 'POST',
                    url: "{{ route('upload.startup.files') }}", //$(this).attr('action'),
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(data) {
                        $(".loader").removeClass("show");
                        $('#uploadProgress').hide();

                        if (data.errors) {
                            jQuery.each(data.errors, function(key, value) {
                                $('#startupForm-error').show();
                                $('#startupForm-error').append('<li>' + value +
                                    '</li>');
                            });
                        } else {

                            if (data) {
                                $.each(data, function(i, obj) {
                                    let fileSizeMB = obj.size_mb ||
                                        1; // fallback to 1MB if not returned from backend

                                    $(".savedFiles").append(`
                                <div class="document-boxes" data-id="${obj.id}" data-size="${fileSizeMB}">
                                    <div class="doc-icon"><img class="center" src="${obj.display_image_path}" ></div>
                                    <div class="action-btns">
                                        <a class="deleteButton text-decoration-none" href="#_">
                                            <i class="fa fa-trash removestartup" id="${obj.id}" data-name="${obj.name}"></i>
                                        </a>
                                    </div>
                                </div>
                            `);

                                    uploadedFilesCount++;
                                    uploadedFilesSize += parseFloat(fileSizeMB);
                                });
                                checkUploadLimits();
                            }
                        }
                    },
                    error: function(xhr) {
                        $(".loader").removeClass("show");
                        $('#uploadProgress').hide();
                        $('#startupForm-error').show().html('');

                        if (xhr.status === 422) {
                            // Laravel validation error
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('#startupForm-error').append('<li>' + value[
                                    0] + '</li>');
                            });
                        } else {
                            // Fallback message for other errors (500, etc.)
                            $('#startupForm-error').html(
                                '<li>Unable to process request. Please refresh the page and try again.</li>'
                            );
                        }
                    }
                });
                $('#startup').val('');
            } else {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                //startup Form Submit via ajax
                $(".loader").addClass("show");
                toastr.options = {
                    "closeButton": true,
                    "timeOut": "3000",
                    "extendedTimeOut": "1000",
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "showEasing": "swing",
                    "hideEasing": "linear",
                    "showMethod": "fadeIn",
                    "hideMethod": "fadeOut"
                };
                
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('startup.perform') }}", //$(this).attr('action'),
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(response) {
                        $(".loader").removeClass("show");
                        $('#NameErrorMsg').html('');
                        $('#EmailErrorMsg').html('');
                        $('#PhoneErrorMsg').html('');
                        $('#GenderErrorMsg').html('');
                        $('#LevelOfEducationErrorMsg').html('');
                        $('#InstituteNameErrorMsg').html('');
                        $('#LinkedinErrorMsg').html('');
                        $('#StartupNameErrorMsg').html('');
                        $('#ProductNameErrorMsg').html('');
                        $('#WebsiteErrorMsg').html('');
                        $('#VerticalErrorMsg').html('');
                        $('#OtherVerticalErrorMsg').html('');
                        $('#FoundingYearErrorMsg').html('');
                        $('#CurrentStageErrorMsg').html('');
                        $('#DescriptionErrorMsg').html('');
                        $('#ProblemStatementErrorMsg').html('');
                        $('#SolutionDescriptionErrorMsg').html('');
                        $('#RevenueErrorMsg').html('');
                        $('#DeclarationErrorMsg').html('');

                        if (response.errors) {
                            if (response.errors.name) {
                                $('#NameErrorMsg').show();
                                $('#NameErrorMsg').append(response.errors.name);
                            }

                            if (response.errors.email) {
                                $('#EmailErrorMsg').show();
                                $('#EmailErrorMsg').append(response.errors.email);
                            }

                            if (response.errors.phone) {
                                $('#PhoneErrorMsg').show();
                                $('#PhoneErrorMsg').append(response.errors.phone);
                            }

                            if (response.errors.gender) {
                                $('#GenderErrorMsg').show();
                                $('#GenderErrorMsg').append(response.errors.gender);
                            }

                            if (response.errors.level_of_education) {
                                $('#LevelOfEducationErrorMsg').show();
                                $('#LevelOfEducationErrorMsg').append(response.errors.level_of_education);
                            }

                            if (response.errors.institute_name) {
                                $('#InstituteNameErrorMsg').show();
                                $('#InstituteNameErrorMsg').append(response.errors.institute_name);
                            }

                            if (response.errors.linkedin) {
                                $('#LinkedinErrorMsg').show();
                                $('#LinkedinErrorMsg').append(response.errors.linkedin);
                            }

                            if (response.errors.startup_name) {
                                $('#StartupNameErrorMsg').show();
                                $('#StartupNameErrorMsg').append(response.errors.startup_name);
                            }

                            if (response.errors.product_name) {
                                $('#ProductNameErrorMsg').show();
                                $('#ProductNameErrorMsg').append(response.errors.product_name);
                            }

                            if (response.errors.website) {
                                $('#WebsiteErrorMsg').show();
                                $('#WebsiteErrorMsg').append(response.errors.website);
                            }

                            if (response.errors.vertical) {
                                $('#VerticalErrorMsg').show();
                                $('#VerticalErrorMsg').append(response.errors.vertical);
                            }

                            if (response.errors.other_vertical) {
                                $('#OtherVerticalErrorMsg').show();
                                $('#OtherVerticalErrorMsg').append(response.errors.other_vertical);
                            }

                            if (response.errors.founding_year) {
                                $('#FoundingYearErrorMsg').show();
                                $('#FoundingYearErrorMsg').append(response.errors.founding_year);
                            }

                            if (response.errors.current_stage) {
                                $('#CurrentStageErrorMsg').show();
                                $('#CurrentStageErrorMsg').append(response.errors.current_stage);
                            }

                            if (response.errors.description) {
                                $('#DescriptionErrorMsg').show();
                                $('#DescriptionErrorMsg').append(response.errors.description);
                            }

                            if (response.errors.problem_statement) {
                                $('#ProblemStatementErrorMsg').show();
                                $('#ProblemStatementErrorMsg').append(response.errors.problem_statement);
                            }

                            if (response.errors.solution_description) {
                                $('#SolutionDescriptionErrorMsg').show();
                                $('#SolutionDescriptionErrorMsg').append(response.errors.solution_description);
                            }

                            if (response.errors.revenue) {
                                $('#RevenueErrorMsg').show();
                                $('#RevenueErrorMsg').append(response.errors.revenue);
                            }

                            if (response.errors.declaration) {
                                $('#DeclarationErrorMsg').show();
                                $('#DeclarationErrorMsg').append(response.errors.declaration);
                            }

                            $(".loader").removeClass("show");
                        } else if (response.status) {
                            window.location.reload();
                        } else {
                            toastr.error(response.message);
                            $(".loader").removeClass("show");
                        }
                    },
                    error: function(xhr, status, error) {
                        let msg = 'An unexpected error occurred.';

                        // Try to get the message from JSON
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        // Try to get message from raw text (for plain text/HTML errors)
                        else if (xhr.responseText) {
                            try {
                                let res = JSON.parse(xhr.responseText);
                                if (res.message) msg = res.message;
                            } catch (e) {
                                msg = xhr.responseText; // Fallback to raw text
                            }
                        }

                        toastr.error(msg, 'Error', {
                            closeButton: true,
                            progressBar: true,
                            timeOut: 5000
                        });

                        $(".loader").removeClass("show");
                        $('#uploadProgress').hide();
                    }
                });
            }
        }));

        //remove file
        $(document).on('click', '.removestartup', function(e) {
            //get  file unique name or id
            var dataId = $(this).attr('id');
            //data-name
            var name = $(this).attr('data-name');
            if (dataId) {
                //remove Div via data-id attribute
                var divToRemove = $('div[data-id="' + dataId + '"]');
                let removedSize = parseFloat(divToRemove.data('size') || 1); // fallback 1MB
                uploadedFilesCount--;
                uploadedFilesSize -= removedSize;
                checkUploadLimits();
                divToRemove.remove();
                var url = '{{ route('remove.startup.files', ':name') }}';
                url = url.replace(':name', name);

                //ajax request for removing file.
                $.ajax({
                    type: 'DELETE',
                    url: url,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(data) {
                        $(".loader").removeClass("show");
                    },
                    error: function(data) {
                        $(".loader").removeClass("show");
                        $('#startupForm-error').show();
                        $('#startupForm-error').html(
                            'Unable to process request. Please refresh the page and try again!!'
                        );
                    }
                });
            }
        });

        $(document).on('click', '.downloadFile', function(e) {
            e.preventDefault(); //stop the browser from following

            var filepath = $(this).attr('data-filepath');
            var link = document.createElement('a');
            link.href = filepath;
            link.download = filepath.split('/').pop(); // Extract the file name from the path
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    });
</script>

@endsection
