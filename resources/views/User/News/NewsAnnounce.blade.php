@extends('User.Layouts.Main')

@section('main')

    <div class="page-heading">
        <h3>News Announcements</h3>
    </div>

    <section id="content-types">
        <div class="row">
            @foreach ($NewsData as $data)
                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-content">
                            {{-- <img class="card-img-top img-fluid" src="assets/images/samples/origami.jpg" alt="Card image cap"
                                style="height: 20rem" /> --}}
                            <div class="card-body">
                                <h4 class="card-title">{{ $data->news_title }}</h4>
                                <p class="card-text">{{ $data->news_desc }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </section>

@endsection
