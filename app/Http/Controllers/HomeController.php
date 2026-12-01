<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $newArrivals = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true)
            ->where('is_new_arrival', true)
            ->latest()
            ->take(4)
            ->get();

        $bestSellers = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true)
            ->where('is_best_seller', true)
            ->orderByDesc('popularity_score')
            ->take(4)
            ->get();

        $limitedEdition = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true)
            ->where('is_limited_edition', true)
            ->latest()
            ->take(3)
            ->get();

        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('home', compact('newArrivals', 'bestSellers', 'limitedEdition', 'categories'));
    }

    public function collections()
    {
        $collections = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true)
            ->orderByDesc('is_limited_edition')
            ->orderByDesc('popularity_score')
            ->get()
            ->groupBy(fn ($product) => $product->collection_name ?: 'ARCHIVE ESSENTIALS');

        return view('pages.collections', compact('collections'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function shipping()
    {
        return view('pages.info', [
            'eyebrow' => 'Customer Service // Dispatch',
            'title' => 'Shipping Information',
            'sections' => [
                [
                    'heading' => 'Processing & Dispatch',
                    'body' => 'All orders from the VOID DEPT. Archive are inspected, hand-packed in unbleached cotton dust sleeves, and dispatched within 1–2 business days from our Jakarta & Antwerp fulfillment studios.',
                ],
                [
                    'heading' => 'Domestic & International Rates',
                    'body' => 'Standard Courier ($12 flat rate, complimentary on orders above $250) arrives within 3–6 business days. Express Archive Courier ($25) delivers within 1–3 business days with signature tracking.',
                ],
                [
                    'heading' => 'Customs & Duties',
                    'body' => 'International shipments may be subject to local import duties upon arrival. Our studio prepares full commercial invoices to minimize transit delays.',
                ],
            ],
        ]);
    }

    public function returns()
    {
        return view('pages.info', [
            'eyebrow' => 'Customer Service // Policy',
            'title' => 'Returns & Exchanges',
            'sections' => [
                [
                    'heading' => '14-Day Return Window',
                    'body' => 'Unworn garments in original condition with all woven archive tags intact may be returned or exchanged within 14 days of delivery.',
                ],
                [
                    'heading' => 'Limited Release Pieces',
                    'body' => 'Numbered Limited Archive garments are eligible for size exchange (subject to stock availability) or store credit within 14 days.',
                ],
                [
                    'heading' => 'Initiating a Return',
                    'body' => 'Email atelier@voiddept.com with your order number (e.g. VOID-2026-XXXX) and reason for return. Our concierge will issue a return authorization.',
                ],
            ],
        ]);
    }

    public function contact()
    {
        return view('pages.info', [
            'eyebrow' => 'Atelier // Inquiries',
            'title' => 'Contact VOID DEPT.',
            'sections' => [
                [
                    'heading' => 'Client Concierge',
                    'body' => 'For sizing consultations, order updates, or archive inquiries: atelier@voiddept.com — Monday to Friday, 10:00–18:00 WIB.',
                ],
                [
                    'heading' => 'Press & Editorial Pulls',
                    'body' => 'Stylists and publications requesting lookbook loans may reach our press desk at press@voiddept.com.',
                ],
                [
                    'heading' => 'Studio Addresses',
                    'body' => 'Jakarta Studio: Jl. Kemang Timur No. 22, Jakarta Selatan. Antwerp Showroom: Kloosterstraat 41 (By Appointment Only).',
                ],
            ],
        ]);
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ]);

        $existing = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($existing) {
            $message = 'This address is already inscribed in the VOID DEPT. dispatch.';
        } else {
            NewsletterSubscriber::create([
                'email' => $validated['email'],
                'subscribed_at' => now(),
            ]);
            $message = 'Welcome to the undefined. You are registered for private drop access.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
