@extends('layout.master')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('css')
    <link href="{{ asset('assets/vendor/apexcharts/apexcharts.css') }}" rel="stylesheet" type="text/css">
    <style>
        .modal-body {
            word-wrap: break-word; 
            white-space: normal; 
        }
        .modal-body p {
            margin-bottom: 10px; 
        }
        .modal-body img {
            max-width: 100%; 
            height: auto;
        }
         .modal-dialog {
            max-width: 700px;
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <!-- Blank start -->
            <div class="row">
                <!-- Default Card start -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Default Card</h5>
                        </div>
                        <div class="card-body">
                            <h6>Where does it come from?</h6>
                            <p class="text-secondary">
                                Contrary to popular belief, Lorem Ipsum is not simply random text. It has
                                roots in a piece of classical Latin literature from 45 BC, making it over 2000
                                years old. Richard McClinton, a Latin professor at Hampered-Sydney College in
                                Virginia, looked up one of the more obscure Latin words, consectetur, from a
                                Lorem Ipsum passage, and going through the cites of the word in classical
                                literature, discovered the undoubtable source. Lorem Ipsum comes from sections
                                1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good
                                and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of
                                ethics, very popular during the Renaissance. The first line of Lorem Ipsum,
                                "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32
                            </p>
                        </div>
                        <div class="card-footer">
                            <p class="float-start text-secondary p-t-10 mb-0">1 day ago</p>
                            <a class="float-end fw-bold" href="#">Read More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Welcome Modal -->
            <div aria-hidden="true" aria-labelledby="welcomeCardLabel" class="modal fade" id="welcomeCardLg" tabindex="-1">
                <div class="modal-dialog modal-fullscreen-lg-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="welcomeCardLabel">Important Message!</h5>
                            <button aria-label="Close" class="btn-close m-0 fs-5" data-bs-dismiss="modal" type="button"></button>
                        </div>
                        <div class="modal-body">
                            @if ($welcomeModal && !empty($welcomeModal->message))
                                <p class="text-secondary fw-600">
                                    <span>{{ $welcomeModal->message }}</span>
                                </p>
                            @endif

                            @if ($welcomeModal && !empty($welcomeModal->image_path))
                                <p>
                                    <img alt="img" class="img-fluid" src="{{ asset('storage/' . $welcomeModal->image_path) }}">
                                </p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-light-secondary btn-sm" data-bs-dismiss="modal" type="button">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    @if (isset($showWelcomeModal))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('Checking if welcome modal should be shown...');
                console.log('showWelcomeModal value:', {{ json_encode($showWelcomeModal) }});

                if ({{ json_encode($showWelcomeModal) }} === true) {
                    console.log('showWelcomeModal is true, attempting to show modal');
                    try {
                        var modalElement = document.getElementById('welcomeCardLg');
                        if (modalElement) {
                            var welcomeModal = new bootstrap.Modal(modalElement, {
                                backdrop: true, 
                                keyboard: true 
                            });
                            welcomeModal.show();
                            console.log('Welcome modal shown successfully');

                            modalElement.addEventListener('hidden.bs.modal', function () {
                                console.log('Modal closed, cleaning up...');
                                document.querySelector('.modal-backdrop')?.remove();
                                document.body.classList.remove('modal-open');
                                document.body.style.overflow = 'auto';
                            });
                        } else {
                            console.error('Modal element not found!');
                        }
                    } catch (error) {
                        console.error('Error showing modal:', error);
                    }
                } else {
                    console.log('showWelcomeModal is false, modal will not be shown');
                }
            });
        </script>
    @endif
@endsection