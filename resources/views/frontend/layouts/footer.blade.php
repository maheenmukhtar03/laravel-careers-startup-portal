<footer class="p-3 bg-dark text-white ff-gothambook footer">
    <div class="container ">

        <div class="footer-container">
            <div class="footer-col t-a-center">
                <h3 class="tc-green"><img class="logo" src="{{asset('assets/images/acme-logo.png')}}" /></h3>
                <div class="social-wrapper">
                    <span><img class="social-icn" src="{{asset('assets/images/icons/social/fb_icn.png')}}" /></span>
                    <span><img class="social-icn" src="{{asset('assets/images/icons/social/insta_icn.png')}}" /></span>
                    <span><img class="social-icn" src="{{asset('assets/images/icons/social/in_icn.png')}}" /></span>
                </div>
            </div>
            <div class="footer-col t-a-center">
                <h3 class="tc-green">CONTACT US</h3>
                <div class="social-wrapper">
                    <div><i class="fa fa-phone"> &nbsp; 0800-ACME (27936) </i>  </div>
                    <div>info@example.com</div>
                    <div>example.com</div>
                </div>
            </div>
            <div class="footer-col t-a-center">
                <h3 class="tc-green">ADDRESS</h3>
                <div class="social-wrapper">
                    <p>Acme (Pvt) Ltd. 123 Example Street, Dubai, UAE</p>
                    <p>+971 4 000 0000</p>
                </div>
            </div>
        </div>
        <div class="text-muted"><p class="copyright"> © {{date('Y')}} Acme (Pvt) Ltd.</p></div>
        <div class="ff-gothambook t-a-center">
            @if(!empty($cmsPages))
                @php $counter=1; @endphp
                @foreach($cmsPages as $cmsPage)
                    
                    <a class="px-2 text-white" href="{{route('cms.pages',Arr::get($cmsPage,'url'))}}" target="_blank"/>{{Arr::get($cmsPage,'page')}}</a>  

                    @if(count($cmsPages) != $counter)
                        |
                    @endif
                    @php $counter++; @endphp

                @endforeach
            @endif
        </div>
    </div>

<link href="{!! url('assets/css/select2.min.css') !!}" rel="stylesheet">
<script>
    function select2Fields(fieldClass='', placholder='', url='')
        {
            $('.'+fieldClass).select2({
                placeholder: placholder,
                tags: true,
                minimumInputLength: 2, // only start searching when the user has input 2 or more characters
                maximumInputLength:100,
                tokenSeparators: [';'],
                ajax: {
                    url:url,
                    dataType: 'json',
                    delay: 250,
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return {
                                    text: item.name,
                                    id: item.name //save name b/c user can also add some tage
                                }
                            })
                        };
                    },
                    cache: true
                }
            });
        } 
</script>

<script src="{!! url('assets/js/select2.min.js') !!}"></script> 

</footer>
