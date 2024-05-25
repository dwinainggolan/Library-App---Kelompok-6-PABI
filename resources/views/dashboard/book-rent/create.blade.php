@extends('layouts.app', ['title' => 'Book Rent'])
@pushOnce('select2:css')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endPushOnce
@section('content')
    <main id="main" class="main">

        <!-- ======= Page Title ======= -->
        <div class="pagetitle">
            <h1>Book Rent</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Main</li>
                    <li class="breadcrumb-item active">Book Rent</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->

        <section class="section faq">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="pt-4 pb-2">
                                <h5 class="card-title text-center pb-0 fs-4">Create Book Rent 📖</h5>
                                <p class="text-center small">
                                    Please fill in the form below to create a book rent.
                                </p>
                            </div>
                            <form action="{{ route('book-rent.store') }}" method="post" class="row g-3 needs-validation">
                                @csrf
                                <div class="col-12">
                                    <label for="selectUsers" class="form-label">Name / Username</label>
                                    <select id="selectUsers" name="user_id"
                                        class="form-select select2 @error('user_id') is-invalid @enderror"
                                        aria-label="Default select example">
                                        <option selected="" disabled>select users</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ ucfirst($user->name) }}</option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="selectBooks" class="form-label">Book Rent</label>
                                    <select id="selectBooks" name="book_id"
                                        class="form-select select2 @error('book_id') is-invalid @enderror">
                                        <option selected="" disabled>select books</option>
                                        @foreach ($books as $book)
                                            <option value="{{ $book->id }}">{{ ucfirst($book->title) }}</option>
                                        @endforeach
                                    </select>
                                    @error('book_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100" type="submit">Rent Book</button>
                                </div>
                                <div class="col-12">
                                    <p class="small mb-0">
                                        <span class="text-danger">*</span> <span class="fw-bold">Note:</span> Rent
                                        book
                                        will be automatically returned after 3 days.
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card basic">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-question-circle"></i> Frequently Asked Questions
                            </h5>
                            <div>
                                <h6>1. Apakah itu memerlukan penelitian tentang kebahagiaan?</h6>
                                <p>Seringkali kita memahaminya. Terjadi berbagai kelembutan dalam hal siapa yang memperoleh kebahagiaan. Tidak ada
                                    apa-apa yang mempertahankan kehidupan, tidak ada yang tidak ada dalam dunia. Yang mana mencapai tempat itu,
                                    siapapun yang memiliki semua orang yang memiliki mereka semua.</p>
                            </div>
                            <div class="pt-2">
                                <h6>2. Apakah keuntungan yang kita dapat jika membaca buku?</h6>
                                <p>Keuntungan yang sangat besar jika kita dapat membaca buku secara rutin
                                    salah satunya ialah
                                    kita mendapat pemikiran lebih luas, ilmu yang kita punya juga lebih ada.</p>
                            </div>
                            <div class="pt-2">
                                <h6>3. Kata motivasi tentang buku?</h6>
                                <p>Buku adalah cara unik manusia untuk memandang dunia. 
                                    Buku menjelajahi semua bagian kehidupan, mengubah kehidupan, dan memungkinkan untuk melihat berbagai hal secara berbeda. 
                                    Buku dapat mengubah hidupmu.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
@pushOnce('select2:js')
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"
        integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
            });
        });
    </script>
@endPushOnce
