<style>
    /* Style for the textarea */
    .cover_letter {
        width: 300px; /* Set a default width */
        height: 400px; /* Set a default height */
        overflow-y: scroll; /* Enable vertical scrollbar */
    }
</style>

<div class="modal" tabindex="-1" role="dialog" id="coverLetterModal" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cover Letter:</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="coverLetterForm" action="{{ route('cover.letter.update', ['candidateId' => Auth::guard('candidate')->user()->id]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    
                    <div class="text-center">
                        <textarea class="cover_letter" id="cover_letter" name="cover_letter" class="bg-light text-dark mx-auto" style="width: 90%;">@if (!empty($candidateCoverLetter)) {{ $candidateCoverLetter }} @endif</textarea>
                    </div>
                        
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $("#coverLetterForm").submit(function(event){
            event.preventDefault(); // Prevent default form submission

            var formData = $(this).serialize(); // Serialize form data

            $.ajax({
                type: "POST",
                url: $(this).attr('action'),
                data: formData,
                success: function(response){
                    setTimeout(() => {
                        $.('loader').show();
                        window.location.reload();
                    }, 3000);                },
                error: function(xhr, status, error){
                    console.error("An error occurred while updating the cover letter:", error);
                    // Optionally, you can handle errors here
                }
            });
        });
    });
</script>
