<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/responsive.css') }}"> --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;700;800&display=swap" rel="stylesheet">

    @stack('css')
</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    @include('partials.tributeModal')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('js/tribute.js') }}"></script>

    @stack('js')

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('submit', '#tributeForm', function(e) {

            e.preventDefault();

            $.ajax({

                url: "{{ route('tribute.submit') }}",
                type: "POST",
                data: $(this).serialize(),

                success: function(res) {
                    console.log(res.tribute.id);
                    if (res.success) {

                        const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));

                        if (modal) {
                            modal.hide();
                        }

                        // Landing button hide
                        $('#nodisplay').hide();

                        // Thank you sections show
                        $('.thankYouSection').show();

                        $('#showName').text(res.tribute.name);
                        $('#showLocation').text(res.tribute.location);

                        // Update counter
                        $('#totalTributes').text(
                            Number(res.totalTributes).toLocaleString('en-IN') + '+'
                        );

                        $('#certificateLink').attr(
                            'href',
                            '/certificate/' + res.tribute.id
                        );

                        let html = '';

                        res.liveTributes.forEach(function(item) {
                            html += `
                                <div class="person">
                                    <span>${item.name.charAt(0).toUpperCase()}</span>
                                    <div>
                                        <b>${item.name}</b>
                                        <p>
                                            <img src="{{ asset('images/location.webp') }}" width="14">
                                            ${item.location}
                                        </p>
                                    </div>
                                    <small>${item.time}</small>
                                </div>
                            `;
                        });

                        $('#liveTributes').html(html);

                        $('#tributeForm')[0].reset();
                    }
                }

            });

        });
    </script>
    
    <script>
        function openMenu(){
            document.getElementById("mobileMenu").classList.add("active");
        }
        function closeMenu(){
            document.getElementById("mobileMenu").classList.remove("active");
        }
    </script>


</body>

</html>