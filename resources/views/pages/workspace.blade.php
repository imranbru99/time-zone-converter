@extends('layouts.app')

@section('title', 'Time Zone Converter Workspace')
@section('meta_description', 'Time Zone Converter with a clearer visual workflow — from first input to export — plus a premium admin overview.')

@section('content')
<section class="section">
    <div class="wrap">
        <h2>Time Zone Converter — visual workspace</h2>
        <p class="lede">Run Time Zone Converter on a calm visual stage — upload or enter inputs, preview results, export cleanly — while ops track usage in Filament.</p>
        
<div class="tool-shell" x-data="toolWorkspace()" x-init="boot()">
    <div class="tool-rail">
        <ol><li class="tool-step" data-step="1"><span>1</span>Add your Time Zone Converter inputs</li><li class="tool-step" data-step="2"><span>2</span>Preview on the visual stage</li><li class="tool-step" data-step="3"><span>3</span>Tune presets</li><li class="tool-step" data-step="4"><span>4</span>Export or share</li></ol>
        <div class="tool-meta">
            <div><span>Status</span><strong x-text="status">Idle</strong></div>
            <div><span>Preset</span><strong x-text="preset">Balanced</strong></div>
        </div>
    </div>
    <div class="tool-stage">
        <header class="tool-stage-head">
            <h3>Time Zone Converter</h3>
            <p>Visual workspace — preview state before you export.</p>
        </header>
        
        <div class="tool-form-grid">
            <label>Primary value<input type="number" x-model.number="a" placeholder="e.g. 100"></label>
            <label>Secondary value<input type="number" x-model.number="b" placeholder="e.g. 12"></label>
            <label>Mode
                <select x-model="mode"><option>Standard</option><option>Advanced</option><option>Compare</option></select>
            </label>
        </div>
        <div class="result-card" x-show="status==='Done'"><strong x-text="result"></strong><span>Demo Time Zone Converter result</span></div>
        
        <div class="tool-actions">
            <button type="button" class="btn btn-ghost" x-on:click="preset = ['Balanced','Fast','Quality'][Math.floor(Math.random()*3)]">Cycle preset</button>
            <button type="button" class="btn btn-primary" x-on:click="runTool()">Run Time Zone Converter</button>
        </div>
        <p class="tool-note">Demo UI for portfolio & local install. Wire queue workers / APIs for production processing.</p>
    </div>
</div>

    </div>
</section>
@endsection
