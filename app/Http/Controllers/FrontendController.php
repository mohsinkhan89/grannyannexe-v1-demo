<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Blog;
use App\Service;
use App\Faq;
use App\Jobs\ContactJob;
use App\Contact;
use App\Team;
use App\ContentPage;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Str;

class FrontendController extends Controller
{
    private function getContentPages()
    {
        return ContentPage::where('status', 1)->get();
    }
    private function getBlogs()
    {
        return Blog::where('status', 1)
		    ->orderBy('id', 'desc')
		    ->get();
    }
    private function getServices()
    {
        return Service::where('status', 1)->get();
    }
    private function getStudioBuilds()
    {
        return [
            [
                'title' => 'The Garden Studio',
                'size' => '5.5m x 4m',
                'price' => 'FROM &pound;67,000 TURNKEY',
                'route' => 'theGardenStudio',
                'image' => 'frontend/assets/img/garden-living/studio-external.png',
                'description' => 'A compact open-plan annexe designed for comfortable independent living with a complete turnkey finish.',
            ],
            [
                'title' => 'The Ashbourne',
                'size' => '9m x 4m',
                'price' => 'FROM &pound;88,350 TURNKEY',
                'route' => 'theGardenStudioBadroom9x',
                'image' => 'frontend/assets/img/garden-living/badroom-9x/studio-external.png',
                'description' => 'A spacious one-bedroom layout with generous living space, modern glazing and a refined residential feel.',
            ],
            [
                'title' => 'The Willow Lodge',
                'size' => '8m x 4m',
                'price' => 'FROM &pound;83,125 TURNKEY',
                'route' => 'theGardenStudioBadroom8x',
                'image' => 'frontend/assets/img/garden-living/badroom-8x/studio-external.png',
                'description' => 'A balanced one-bedroom annexe with a practical footprint, privacy and year-round comfort built in.',
            ],
            [
                'title' => 'The Garden Retreat',
                'size' => '6.5m x 6.5m',
                'price' => 'FROM &pound;93,700 TURNKEY',
                'route' => 'theGardenStudioBadroomGardenRetreat',
                'image' => 'frontend/assets/img/garden-living/badroom-6x/studio-external.png',
                'description' => 'A larger garden annexe made for long-term family living, with extra space and a calm contemporary finish.',
            ],
        ];
    }
    public function index()
    {
        $view = 'frontend.index';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $Teams = Team::where('status', 1)->get();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','Teams','contentpages'));
    }

    public function about()
    {
        $view = 'frontend.about';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','contentpages'));
    }

    public function testimonials()
    {
        $view = 'frontend.testimonials';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs', 'services', 'contentpages'));
    }

    public function testimonialDetail($slug)
    {
        $testimonialPages = [
            '12m-x-6m-luxury-granny-annexe-client-handover' => 'frontend.testimonial-detail',
            '12m-x-6m-steel-frame-garden-annexe-bespoke-garden-living' => 'frontend.testimonial-detail',
            '9-2m-x-3-5m-contemporary-granny-annexe-client-handover' => 'frontend.testimonial-detail-bournemouth',
            '9-2m-x-3-5m-contemporary-granny-annexe-stylish-compact-garden-living' => 'frontend.testimonial-detail-bournemouth',
            '9m-x-6m-accessible-luxury-granny-annexe-client-handover' => 'frontend.testimonial-detail-cardiff',
            '6m-x-6-6m-contemporary-luxury-granny-annexe-client-handover' => 'frontend.testimonial-detail-huddersfield',
            '9m-x-4m-luxury-pitched-roof-granny-annexe-client-handover' => 'frontend.testimonial-detail-oxford',
            '13-5m-x-6-5m-luxury-two-bedroom-granny-annexe-client-handover' => 'frontend.testimonial-detail-sidcup',
        ];

        $locationTestimonials = [
            'stockton-on-tees-garden-annexe-project-walkthrough' => [
                'location' => 'Stockton-on-Tees',
                'title' => 'Inside a Bespoke Garden Annexe in Stockton on Tees',
                'meta_description' => 'Step inside a completed bespoke garden annexe in Stockton-on-Tees and explore its layout, proportions and finishes in this project walkthrough.',
                'card_title' => 'Stockton on Tees Garden Annexe Project Walkthrough',
                'intro' => 'Step inside our completed Stockton-on-Tees annexe for a closer look at the layout, the finishes and how the space feels as you move through it.',
                'paragraphs' => [
                    'How much space would feel right for your family? Join us inside this completed garden annexe in Stockton-on-Tees. As you follow the walkthrough, you can get a sense of the proportions, see how the rooms relate to one another and look at the finishes up close.',
                    'If you’re sketching ideas for your own garden, picture an ordinary day as you watch. Where would you put your favourite chair? Which spaces would you want close together? Seeing a finished annexe can make those early design decisions easier.',
                ],
                'image' => 'frontend/assets/testimonials/video-gift-stockton-hd.jpg',
                'video' => 'https://www.youtube.com/embed/j-3znarJCCM?autoplay=1&rel=0',
                'video_heading' => 'Walk through the completed Stockton-on-Tees annexe',
                'video_text' => 'See the layout, proportions and finishes up close, and imagine how a bespoke annexe could work for your family.',
                'review' => 'Seeing a finished annexe can make those early design decisions easier.',
                'reviewer' => 'Stockton-on-Tees Garden Annexe',
                'review_label' => 'Project walkthrough',
                'features' => [],
            ],
            '9-93m-x-4-70m-one-bedroom-granny-annexe-staines-client-handover' => [
                'location' => 'Wraysbury, Staines-upon-Thames',
                'title' => 'Inside a One-Bedroom Garden Annexe in Staines upon Thames',
                'meta_description' => 'Explore a 9.93m x 4.70m one-bedroom garden annexe in Wraysbury, Staines-upon-Thames, with fitted kitchen, storage and anthracite French doors.',
                'card_title' => '9.93 m × 4.70 m One-Bedroom Granny Annexe – Staines Client Handover',
                'intro' => 'Meet our clients at handover in Wraysbury, Staines-upon-Thames, and explore their 46.7 m² one-bedroom garden annexe with anthracite French doors and a fitted kitchen.',
                'paragraphs' => [
                    'At just under ten metres long, this steel-frame garden annexe in Wraysbury has space for a living room, fitted kitchen, separate bedroom and shower room. Its 9.93 m × 4.70 m footprint makes it a useful example for anyone planning one-bedroom accommodation in a long garden.',
                    'A pair of 1.5 m-wide French doors opens onto the garden. The anthracite frames sit against composite cladding, which wraps around the front and both sides. Inside, white plastered walls and laminate flooring give the rooms a simple backdrop for the clients’ own furniture.',
                    'The layout also makes room for two sets of double-door storage, and the bedroom design allows for a dressing table with sockets positioned to suit it. Watch the handover to hear from the clients themselves and see how those choices came together.',
                ],
                'image' => 'frontend/assets/testimonials/video-gift-staines-hd.jpg',
                'video' => 'https://www.youtube.com/embed/2pixAftz_uU?autoplay=1&rel=0',
                'video_heading' => 'Watch the Staines client handover',
                'video_text' => 'Hear from the clients and see how the one-bedroom layout, storage and finishes came together.',
                'review' => 'Watch the handover to hear from the clients themselves and see how those choices came together.',
                'reviewer' => 'One-Bedroom Granny Annexe',
                'review_label' => 'Staines client handover',
                'features' => [
                    ['title' => 'Footprint', 'text' => '9.93 m × 4.70 m, providing 46.7 m² of one-bedroom accommodation.'],
                    ['title' => 'Living spaces', 'text' => 'Living room, fitted kitchen, separate bedroom and shower room.'],
                    ['title' => 'Garden access', 'text' => 'A pair of 1.5 m-wide French doors with anthracite frames.'],
                    ['title' => 'Exterior', 'text' => 'Composite cladding across the front and both sides.'],
                    ['title' => 'Interior finish', 'text' => 'White plastered walls and laminate flooring.'],
                    ['title' => 'Storage', 'text' => 'Two sets of double-door storage built into the layout.'],
                    ['title' => 'Bedroom detail', 'text' => 'Space for a dressing table with sockets positioned to suit it.'],
                    ['title' => 'Structure', 'text' => 'A steel-frame garden annexe designed for a long garden.'],
                ],
            ],
            '7m-x-6-81m-two-bedroom-granny-annexe-rowley-regis' => [
                'location' => 'Rowley Regis',
                'title' => 'Inside a Two-Bedroom Garden Annexe in Rowley Regis',
                'meta_description' => 'Explore a compact 7m × 6.81m two-bedroom garden annexe in Rowley Regis with French doors, composite cladding and underfloor heating.',
                'card_title' => '7 m × 6.81 m Two-Bedroom Granny Annexe – Rowley Regis',
                'intro' => 'Take a look inside this 47.7 m² garden annexe in Rowley Regis. A near-square layout makes room for two bedrooms, while wide French doors connect the living space to the garden.',
                'paragraphs' => [
                    'At seven metres across and almost as deep, this Rowley Regis annexe shows how two bedrooms can fit into a garden without a long stretch of land. The 47.7 m² footprint also accommodates a kitchen, living space and a shower room.',
                    'From the garden, the entrance is framed by CanExel composite cladding and a pair of anthracite French doors. At 1.5 metres wide, the doors bring daylight into the living space even when they’re closed. The front elevation carries the composite finish, with insulated steel panels along the sides and rear.',
                    'Inside, white plastered walls and laminate flooring keep the finish simple. Electric underfloor heating in the living space and bedrooms leaves the walls free for a sofa, beds and storage. The shower room has its own heated towel rail.',
                    'Watch the Rowley Regis walkthrough to see how the two-bedroom layout works within this compact footprint.',
                ],
                'image' => 'https://i.ytimg.com/vi/JH5hQJGxkqA/maxresdefault.jpg',
                'video' => 'https://www.youtube.com/embed/JH5hQJGxkqA?autoplay=1&rel=0',
                'video_heading' => 'See how the two-bedroom Rowley Regis layout works',
                'video_text' => 'Watch the walkthrough to explore the compact footprint, two-bedroom layout and completed finishes.',
                'review' => 'Watch the Rowley Regis walkthrough to see how the two-bedroom layout works within this compact footprint.',
                'reviewer' => 'Two-Bedroom Granny Annexe',
                'review_label' => 'Rowley Regis walkthrough',
                'features' => [
                    ['title' => 'Footprint', 'text' => '7 m × 6.81 m, providing 47.7 m² of accommodation.'],
                    ['title' => 'Layout', 'text' => 'Two bedrooms, a kitchen, living space and shower room.'],
                    ['title' => 'Garden access', 'text' => 'A pair of 1.5 metre-wide anthracite French doors.'],
                    ['title' => 'Exterior finish', 'text' => 'CanExel composite cladding across the front elevation.'],
                    ['title' => 'Side and rear finish', 'text' => 'Insulated steel panels along the sides and rear.'],
                    ['title' => 'Interior finish', 'text' => 'White plastered walls and laminate flooring.'],
                    ['title' => 'Heating', 'text' => 'Electric underfloor heating in the living space and bedrooms.'],
                    ['title' => 'Shower room', 'text' => 'A dedicated shower room with its own heated towel rail.'],
                ],
            ],
        ];

        if (isset($locationTestimonials[$slug])) {
            $blogs = $this->getBlogs();
            $services = $this->getServices();
            $contentpages = $this->getContentPages();
            $story = $locationTestimonials[$slug];

            return view('frontend.testimonial-detail-location', compact('blogs', 'services', 'contentpages', 'story'));
        }

        abort_unless(isset($testimonialPages[$slug]), 404);

        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();

        return view($testimonialPages[$slug], compact('blogs', 'services', 'contentpages'));
    }

    public function process()
    {
        $view = 'frontend.process';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','contentpages'));
    }

    public function service()
    {
        $view = 'frontend.services';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','contentpages'));
    }

    public function servicedetail($slug)
    {
        $view = 'frontend.servicedetail';
        $serviceDetails = Service::where('status', 1)->where('slug', $slug)->firstOrFail();
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','serviceDetails','contentpages'));
    }

    public function price()
    {
        $view = 'frontend.prices';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','contentpages'));
    }

    public function gallery()
    {
        $view = 'frontend.gallery';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','contentpages'));
    }

    public function faq()
    {
        $view = 'frontend.faqs';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function teamDetails()
    {
        $view = 'frontend.team-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $Teams = Team::where('status', 1)->get();
        return view($view, compact('blogs','services','Teams','contentpages'));
    }

    public function londonDetails()
    {
        $view = 'frontend.london-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function manchesterDetails()
    {
        $view = 'frontend.manchester-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function birminghamDetails()
    {
        $view = 'frontend.birmingham-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function nottinghamDetails()
    {
        $view = 'frontend.nottingham-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function coventryDetails()
    {
        $view = 'frontend.coventry-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function derbyDetails()
    {
        $view = 'frontend.derby-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function leicesterDetails()
    {
        $view = 'frontend.leicester-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function tamworthDetails()
    {
        $view = 'frontend.tamworth-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function worcesterDetails()
    {
        $view = 'frontend.worcester-details';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function theStudio()
    {
        $view = 'frontend.the-studio';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $studioBuilds = $this->getStudioBuilds();
        return view($view, compact('blogs','services','contentpages','studioBuilds'));
    }

    public function theGardenStudio()
    {
        $view = 'frontend.the-garden-studio';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function accessibleGardenAnnexes()
    {
        $view = 'frontend.accessible-garden-annexes';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function theGardenStudioBadroom()
    {
        $view = 'frontend.the-studio-badroom-one-fivem';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function theGardenStudioBadroom9x()
    {
        $view = 'frontend.the-studio-badroom-one-ninem';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function theGardenStudioBadroom8x()
    {
        $view = 'frontend.the-studio-badroom-one-eightm';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }
    public function theGardenStudioBadroomGardenRetreat()
    {
        $view = 'frontend.the-studio-bedroom-graden-retreat';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function theForeverLodge()
    {
        $view = 'frontend.the-forever-lodge';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function theGrandLodge()
    {
        $view = 'frontend.the-grand-lodge';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }

    public function theGrandHaven()
    {
        $view = 'frontend.the-garden-haven';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        $faqs = Faq::where('status', 1)->get();
        return view($view, compact('blogs','services','faqs','contentpages'));
    }


    public function blogs()
    {
        $view = 'frontend.blog';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services','contentpages'));
    }

    public function blogDeails($slug)
    {
        $view = 'frontend.blogdetail';
        $blogDetail = Blog::with('faqs')->where('slug', $slug)->firstOrFail();
        $popularblogs = Blog::where('status',1)->where('id','!=', $blogDetail->id)->inRandomOrder()->take(4)->get();
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','blogDetail','popularblogs','services','contentpages'));
    }

    public function contact()
    {
        $view = 'frontend.contact';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return response()->view($view, compact('blogs','services', 'contentpages'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function paymentmilestone()
    {
        $view = 'frontend.milestone';
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs','services', 'contentpages'));
    }

    public function ContentPages($slug)
    {
        $view = 'frontend.content-page';
        $ContentPageDetails = ContentPage::where('slug', $slug)->firstOrFail();
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return view($view, compact('blogs', 'services', 'ContentPageDetails', 'contentpages'));
    }

    public function contactToken()
    {
        return response()->json(['token' => csrf_token()])
            ->header('Cache-Control', 'no-store, private');
    }

    public function contactSubmit(request $request)
    {
        foreach (['first_name', 'last_name', 'email', 'message'] as $field) {
            if (is_string($request->input($field))) {
                $request->merge([$field => trim($request->input($field))]);
            }
        }

        // Normalize UK national and international notation before validation.
        if (is_string($request->input('phone'))) {
            $phone = preg_replace('/[\s()-]+/', '', trim($request->input('phone')));
            if (strpos($phone, '0044') === 0) {
                $phone = '+44'.substr($phone, 4);
            } elseif (strpos($phone, '44') === 0) {
                $phone = '+'.$phone;
            } elseif (strpos($phone, '0') === 0) {
                $phone = '+44'.substr($phone, 1);
            } elseif (preg_match('/^[1-9][0-9]*$/D', $phone)) {
                $phone = '+44'.$phone;
            }
            $phone = preg_replace('/^\+440/', '+44', $phone);
            $request->merge(['phone' => $phone]);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:120', 'regex:/^(?=.*\p{L})[\p{L}\p{M} \x{0027}\x{2019}.\-]+$/u'],
            'last_name' => ['required', 'string', 'max:120', 'regex:/^(?=.*\p{L})[\p{L}\p{M} \x{0027}\x{2019}.\-]+$/u'],
            'email' => 'required|email|max:255',
            'phone' => ['required', 'string', 'regex:/^\+44(?:1[0-9]{8,9}|[235789][0-9]{9}|800[0-9]{6}|8001111)$/D'],
            'postcode' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:10000',
        ], [
            'first_name.regex' => 'Please enter a valid first name.',
            'last_name.regex' => 'Please enter a valid last name.',
            'phone.regex' => 'Please enter a UK phone number, for example 07700 900123 or +44 7700 900123.',
        ]);
        $data = new Contact();
        $data->name = trim($validated['first_name'].' '.($validated['last_name'] ?? ''));
        $data->email = $validated['email'];
        $data->phone = $validated['phone'];
        $data->postcode = $validated['postcode'] ?? '';
        $data->project_type = '';
        $data->message = $validated['message'] ?? '';
        $data->save();

        try {
            dispatch(new ContactJob($data->id, $data->email, 'contactuser'));
            foreach (explode(',', (string) setting('site.Notification_Email')) as $email) {
                $email = trim($email);
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    dispatch(new ContactJob($data->id, $email, 'admin'));
                }
            }
        } catch (\Throwable $exception) {
            // The enquiry is saved even if notification delivery fails.
            report($exception);
        }
        $reference = Str::random(32);
        $request->session()->put('contact_confirmation', $reference);
        $redirect = route('thankyouPage', $reference);
        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => "Thank you, we'll be in touch soon.", 'redirect' => $redirect]);
        }
        return redirect()->to($redirect);
    }

    public function accessibleContactSubmit(Request $request)
    {
        $request->validate([
            'g-recaptcha-response' => ['required', 'string'],
        ], [
            'g-recaptcha-response.required' => 'Please confirm that you are not a robot.',
        ]);

        try {
            $captcha = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            throw ValidationException::withMessages([
                'g-recaptcha-response' => 'Captcha verification is temporarily unavailable. Please try again.',
            ]);
        }

        if (!$captcha->successful() || !$captcha->json('success')) {
            throw ValidationException::withMessages([
                'g-recaptcha-response' => 'Captcha verification failed. Please try again.',
            ]);
        }

        return $this->contactSubmit($request);
    }

    public function thankyouPage(Request $request, $refkey)
    {
        abort_unless(is_string($request->session()->get('contact_confirmation')) && hash_equals($request->session()->get('contact_confirmation'), $refkey), 404);
        $blogs = $this->getBlogs();
        $services = $this->getServices();
        $contentpages = $this->getContentPages();
        return response()->view('frontend.contact-thankyou', compact('blogs', 'services','contentpages'))
            ->header('Cache-Control', 'no-store, private');
    }
}

