@extends('backend.layouts.app-master')
@section('content')

<div class="text-end mb-4 "><button class="btn btn-outline-primary btn-sm" onclick="printSection()"><i class="fa fa-print me-1"></i>Print</button></div>
<section style="background-color: #eee;" id="printSection" class="mb-3">
    <div class="container py-2" id="container">
        <div class="page-content bg-white p-lg-5 px-2">
            <div class="mb-4 border-0">
                <div class="card-body">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">StartUp Detail</h2>
                        <span class="text-muted">{{ date(config('constants.date_time_format'), strtotime(Arr::get($startups, 'created_at'))) }}</span>
                    </div>
                    {{-- <h2>StartUp Detail</h2> --}}
                    <hr class="my-4">
                    <!-- Founder Information -->
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Founder Name:</div>
                        <div class="col-md-8 text-muted">{{ $startups->name ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Founder Mobile Number:</div>
                        <div class="col-md-8 text-muted">
                            <a class="d-flex align-items-center text-decoration-none"
                                href="tel:{{ Arr::get($startups, 'phone') }}"><i
                                    class="fa fa-phone me-2"></i>
                                {{ Arr::get($startups, 'phone') ?? '-' }}
                            </a>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Founder Email:</div>
                        <div class="col-md-8 text-muted">{{ $startups->email ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">
                            Founder Gender:
                        </div>
                        <div class="col-md-8 text-muted">
                            {{ config('constants.gender_options')[Arr::get($startups, 'gender')] ?? '' }}
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">
                            Founder Level of Education:
                        </div>
                        <div class="col-md-8 text-muted">
                            {{ config('constants.level_of_educations')[Arr::get($startups, 'level_of_education')] ?? '' }}
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">
                            Founder Institute Names:
                        </div>
                        <div class="col-md-8 text-muted">
                            {{ $startups->institute_names ?? '' }}
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">
                            Founder Linkedin:
                        </div>
                        <div class="col-md-8 text-muted">
                            {{ Arr::get($startups, 'linkedin') }}
                        </div>
                    </div>
                    <!-- Founder Information -->
                    <hr class="my-4">
                    <!-- StartUp Information -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-3">
                                <h6 class="card-header p-2">StartUp Information</h6>
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">
                                            StartUp Name:
                                        </div>
                                        <div class="col-md-8 text-muted">
                                            @if (!empty(Arr::get($startups, 'startup_name')))
                                                {{ Arr::get($startups, 'startup_name') }}
                                            @endif
                                        </div>
                                        <div class="col-md-4 fw-bold">
                                            Product Name:
                                        </div>
                                        <div class="col-md-8 text-muted">
                                            @if (!empty(Arr::get($startups, 'product_name')))
                                                {{ Arr::get($startups, 'product_name') }}
                                            @endif
                                        </div>
                                        <div class="col-md-4 fw-bold">
                                            Website:
                                        </div>
                                        <div class="col-md-8 text-muted">
                                            @if (!empty(Arr::get($startups, 'website')))
                                                <a class="d-flex align-items-center text-decoration-none"
                                                    href="{{ Arr::get($startups, 'website') }}">
                                                    {{ Arr::get($startups, 'website') }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="col-md-4 fw-bold">
                                            Vertical:
                                        </div>
                                        <div class="col-md-8 text-muted">
                                            @php
                                                $verticalId = Arr::get($startups, 'vertical');
                                                $verticals = config('constants.vertical');
                                                $verticalName = $verticalId == 16
                                                    ? Arr::get($startups, 'other_vertical')
                                                    : ($verticals[$verticalId] ?? '');
                                            @endphp
                                            @if (!empty($verticalName))
                                                {{ $verticalName }}
                                            @endif
                                        </div>
                                        <div class="col-md-4 fw-bold">
                                            Current Stage:
                                        </div>
                                        @php
                                            $stageId = Arr::get($startups, 'current_stage');
                                            $stageName = config('constants.stage')[$stageId] ?? '';
                                        @endphp
                                        @if (!empty($stageName))
                                            <div class="col-md-8 text-muted">
                                                {{ $stageName }}
                                            </div>
                                        @endif
                                        <div class="col-md-4 fw-bold">
                                            Founding Year:
                                        </div>
                                        <div class="col-md-8 text-muted">
                                            @if (!empty(Arr::get($startups, 'founding_year')))
                                                {{ Arr::get($startups, 'founding_year') }}
                                            @endif
                                        </div>
                                        <div class="col-md-4 fw-bold">
                                            Revenue:
                                        </div>
                                        <div class="col-md-8 text-muted">
                                            @if (!empty(Arr::get($startups, 'revenue')))
                                                {{ Arr::get($startups, 'revenue') }}
                                            @endif
                                        </div>
                                    </div>
                                    <hr class="my-4">
                                    <br>
                                    <div class="row mb-2">
                                        <div class="col-md-6">
                                            <div class="card mb-3">
                                                <h6 class="card-header p-2">Problem Statement</h6>
                                                <div class="card-body">
                                                    <div class="row">
                                                        {!! Arr::get($startups, 'problem_statement') !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card mb-3">
                                                <h6 class="card-header p-2">Solution Description</h6>
                                                <div class="card-body">
                                                    <div class="row">
                                                        {!! Arr::get($startups, 'solution_description') !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="card mb-3">
                                                <h6 class="card-header p-2">Description</h6>
                                                <div class="card-body">
                                                    <div class="row">
                                                        {!! Arr::get($startups, 'description') !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- StartUp Information -->
                    <hr class="my-4">
                    <!-- StartUp Documents -->
                    @if($documents && $documents->count())
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-3">
                                    <h6 class="card-header p-2">StartUp Documents</h6>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            @foreach ($documents as $doc)
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="border rounded shadow-sm p-3 h-100 d-flex flex-column justify-content-between">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div>
                                                                @php
                                                                    $fileIcon = Helper::isFileExtensionForIcon($doc->file)
                                                                        ? asset(config('constants.files.filetypes') . '/' . Helper::isFileExtensionForIcon($doc->file))
                                                                        : asset(config('constants.files.filetypes') . '/file.png');
                                                                @endphp
                                                                <img src="{{ $fileIcon }}" alt="File Icon" style="width: 40px; height: 40px;">
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <p class="mb-1 fw-semibold text-truncate" title="{{ $doc->file }}">{{ $doc->file }}
                                                            </div>
                                                        </div>
                                                        <div class="d-flex justify-content-end mt-2 gap-2">
                                                            <a href="{{ asset(config('constants.files.douments') . $doc->file) }}"
                                                            class="btn btn-sm btn-outline-primary viewFile"
                                                            data-filepath="{{ asset(config('constants.files.douments') . $doc->file) }}">
                                                                <i class="fa fa-eye"></i> View
                                                            </a>
                                                            <a href="{{ asset(config('constants.files.douments') . $doc->file) }}"
                                                            class="btn btn-sm btn-outline-secondary downloadFile"
                                                            data-filepath="{{ asset(config('constants.files.douments') . $doc->file) }}">
                                                                <i class="fa fa-download"></i> Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div> <!-- .row -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <!-- StartUp Documents --> 
                    <hr class="my-4">
                </div>
            </div>
        </div>
    </div>
</section>

<script>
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

    $(document).on('click', '.viewFile', function(e) {
        e.preventDefault(); //stop the browser from following

        var filepath = $(this).attr('data-filepath');
        window.open(filepath, '_blank');
    });

    function printSection()
    {
       var printContents = document.getElementById("printSection").innerHTML;
       var originalContents = document.body.innerHTML;
       document.body.innerHTML = "<html><head><title></title></head><body>" + printContents + "</body>";
       window.print();
       document.body.innerHTML = originalContents;
    } 

</script>

@endsection
