@extends('layouts.app')

@section('title', 'UTS Page 2 - Document Object Model')

@section('content')
<div>
    <h1>Soal Essay: Document Objek Model</h1>
    
    <div>
        <img id="img1" src="{{ asset('images/flo1.jpg') }}" alt="Flower 1">
        <img id="img2" src="{{ asset('images/flo2.jpg') }}" alt="Flower 2">
        <img id="img3" src="{{ asset('images/flo3.jpg') }}" alt="Flower 3">
    </div>

    <p id="text1">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
    </p>

    <form action="#">
        <input type="button" id="chtext" value="Change Text Color">
        <input type="button" id="bccol" value="Change Background Color">
    </form>

    <div id="basket" style="border-style:solid">
        <p id="basketstat">The flower basket currently contain 0 flowers</p>
    </div>

    <!-- Navigation Button -->
    <div style="margin-top: 40px; text-align: center;">
        <a href="{{ route('uts.page1') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-arrow-left"></i> Prev
        </a>
    </div>



    <div id="colorPopup" class="popup-overlay">
        <div class="popup-content">
            <h3>Input your color</h3>
            <input type="text" id="colorInput" placeholder="e.g., red, blue, #ff0000">
            <div class="popup-buttons">
                <button type="button" id="cancelBtn">Cancel</button>
                <button type="button" id="okBtn">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection
