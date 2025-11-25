<?php

use App\Livewire\CreatePost;
use App\Livewire\SuperAdmin\LanguageCreate;
use Illuminate\Support\Facades\Route;

Route::get("", function () {
    return view("welcome");
});

Route::get("ok", LanguageCreate::class);
