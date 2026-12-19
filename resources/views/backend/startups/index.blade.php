@extends('backend.layouts.app-master')
@section('content')
<style>
tr[data-url] {
  cursor: pointer;
  transition: background-color 0.3s;
}

tr[data-url]:hover {
  background-color: #f0f0f0;
}
</style>

<div class="bg-light p-4 rounded">
    <h2>StartUps</h2>
    <div class="lead  mb-3">
        Manage StartUps here.
    </div>
    <!-- <form class="form-inline" method="GET" action="{{ route('startup.index') }}">
        <div class="row mb-3">
            <div class="col-sm-3">
                <input type="hidden" value="{{date('Y-m-d h:i:s A')}}" name="val" />
                <input type="date" class="form-control p-2" name="created_at_from"
                    value="{{ substr($filterData['created_at_from'],0,10) ?? '' }}">
            </div>
            <div class="col-sm-3">
                <input type="date" class="form-control p-2" name="created_at_to"
                    value="{{ substr($filterData['created_at_to'],0,10) ?? '' }}">
            </div>
            <div class="col-sm-1">
                <button type="submit" class="btn btn-primary btn-sm ">Search</button>
            </div>
            <div class="col-sm-3"> 
                <a href="{{ route('startup.index') }}" class="btn btn-primary btn-sm">Reset</a>
            </div>
        </div>
    </form> -->
    

    <div class="d-xxl-flex d-xl-flex d-lg-flex  d-block my-2 align-items-center justify-content-between text-center text-xxl-start text-xl-start text-lg-start">
        @if ($startups->total() > 0)
            <div class="showing-result-section">
                Showing results {{ $startups->firstItem() }} to {{ $startups->lastItem() }} of {{ $startups->total() }}
            </div>
        @else
            <div class="showing-result-section">
                No results found.
            </div>
        @endif

        <div class="d-flex justify-content-end">
            {!! $startups->appends(Request::except('page'))->onEachSide(0)->links() !!}
        </div>
    </div>

    <div class="table-scroll-hr">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Founder Name</th>
                    <th>Founder Email</th>
                    <th>Founder Number</th>
                    <th>Startup Name</th>
                    <th>Founding Year</th>
                    <th>Revenue</th>
                    <th>Candidate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($startups))
                @foreach($startups as $startup)
                <tr>
                    <td>{{ Arr::get($startup,'name') }}</td>
                    <td>{{ Arr::get($startup,'email') }}</td>
                    <td>{{ Arr::get($startup,'phone') }}</td>
                    <td>{{ Arr::get($startup,'startup_name') }}</td>
                    <td>{{ Arr::get($startup,'founding_year') }}</td>
                    <td>{{ Arr::get($startup,'revenue') }}</td>
                    <td><a href="{{ route('candidates.show', $startup->candidate_id) }}">{{$startup->candidate->full_name }}</a></td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{ route('startup.show', $startup->candidate_id) }}">Show</a>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end">
        {!! $startups->appends(Request::except('page'))->render() !!}
    </div>

</div>


<script type="text/javascript">

function ConfirmDelete() {
    var x = confirm("Are you sure you want to delete?");
    if (x) {
        return true;
    } else {

        event.preventDefault();
        return false;
    }
}

$("#showFilterBox").click(function() {
    $("#filterBox").toggle();
});

</script>

@endsection