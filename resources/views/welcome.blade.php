@push('head')
<link rel="stylesheet" href="{{ asset('css/economia/economics.css') }}">
@endpush
@include('layouts.api_economics_layouts.header')
@extends('layouts.api_economics_layouts.app')



@section('title', 'Painel Econômico')

@section('content')


<div class="row g-4 mb-4">

    <!-- CARD DÓLAR -->
    <div class="col-md-4">
        <div class="main-card card-dollar">
            <h5 class="text-success">💵 Dólar Hoje</h5>
            <p id="usdValue" class="price-big text-success">Carregando...</p>
            <small id="dataDollar">Última atualização...</small>
        </div>
    </div>

    <!-- CARD BITCOIN -->
    <div class="col-md-4">
        <div class="main-card card-bitcoin">
            <h5 class="text-warning">₿ Bitcoin (USD)</h5>
            <p id="btcPrice" class="price-big text-warning">Carregando...</p>
            <small id="dataBitcoin">Última atualização...</small>
        </div>
    </div>

    <!-- CARD MANCHETE -->
    <div class="col-md-4">
        <div class="main-card card-news">
            <h5 class="text-primary">📰 Manchete do Dia</h5>
            <div id="newsHighlight" class="text-muted small">Carregando...</div>
        </div>
    </div>

</div>


    <h4 class="section-title-line">Últimas Notícias</h4>
  <div id="newsContainer" class="row gy-3"></div>

  <div class="text-center mt-4">
    <button id="btnCarregarMais" class="btn btn-outline-success px-4 btn-load">
      Carregar mais
    </button>
  </div>



{{-- jQuery CDN --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@stack('scripts')
@endsection
