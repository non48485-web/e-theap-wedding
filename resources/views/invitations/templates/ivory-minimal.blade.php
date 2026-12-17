@extends('layouts.app')

@section('title', $event->title_km . ' • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
    @include('invitations.partials.invitation-core', [
        'theme' => [
            'emblem' => '❖',
            'outer_bg' => 'bg-stone-800',
            'frame_bg' => 'bg-[#FAF8F4]',
            'frame_text' => 'text-[#3D2E23]',
            'cover_bg' => 'bg-gradient-to-b from-[#F5EFE6] via-[#EFE6D8] to-[#E5D9C7]',
            'cover_text' => 'text-[#3D2E23]',
            'cover_title' => 'text-[#3D2E23]',
            'cover_accent' => 'text-[#8C7058]',
            'cover_border' => 'border-[#B39B83]/70',
            'cover_inner_border' => 'border-[#B39B83]/35',
            'guest_box' => 'bg-white/85 border-[#B39B83]/60 text-[#3D2E23]',
            'open_btn' => 'bg-[#5C4738] text-white hover:bg-[#463529]',
            'floating_btn' => 'bg-[#5C4738] text-amber-100 border-[#B39B83]',
            'lang_pill_wrap' => 'bg-white/95 border-stone-300',
            'lang_pill_active' => 'bg-[#5C4738] text-white',
            'lang_pill_idle' => 'text-[#5C4738]',
            'card_bg' => 'bg-white',
            'card_border' => 'border-stone-200',
            'soft_box' => 'bg-[#FAF7F2] border-stone-200',
            'heading_text' => 'text-[#4A382B]',
            'accent_text' => 'text-[#8C7058]',
            'divider_line' => 'bg-[#B39B83]/60',
            'timeline_line' => 'before:bg-stone-300',
            'timeline_dot' => 'bg-[#5C4738] border-stone-300',
            'badge' => 'bg-stone-100 text-[#4A382B]',
            'primary_btn' => 'bg-[#5C4738] hover:bg-[#463529] text-white border-[#5C4738]',
            'input_style' => 'bg-white border-stone-300 text-stone-900 focus:border-[#5C4738]',
        ],
    ])
@endsection
