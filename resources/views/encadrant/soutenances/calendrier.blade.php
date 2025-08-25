@extends('layouts.encadrant')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Calendrier des Soutenances</h4>
            <p class="mb-0">Encadrant: {{ $encadrant->prenomEnc }} {{ $encadrant->nomEnc }}</p>
        </div>
        <div class="card-body">
            @if($soutenances->isEmpty())
                <div class="alert alert-info">Aucune soutenance planifiée pour vos étudiants.</div>
            @else
                <div id="calendar"></div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    #calendar {
        min-height: 70vh;
        width: 100%;
    }
    .fc-event {
        cursor: pointer;
        border: none;
        font-size: 0.9em;
        padding: 2px 5px;
    }
</style>
@endsection

@section('scripts')
<script>
    window.soutenances = @json($soutenances);
</script>
@vite(['resources/js/encadrant-calendar.js'])
@endsection