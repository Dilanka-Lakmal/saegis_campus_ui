<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = [
            'Admissions' => [
                [
                    'q' => 'How do I apply for a programme?',
                    'a' => 'Click the Apply Now button at the top of the website, choose your programme, and complete the application form. Our admissions team will contact you after reviewing your application.',
                ],
                [
                    'q' => 'What are the general entry requirements?',
                    'a' => 'Entry requirements depend on the programme and level you choose. Please open the programme page to see its specific requirements. [CHECK: add the general minimum, e.g. O/L or A/L results]',
                ],
                [
                    'q' => 'When are the intakes?',
                    'a' => 'Intake dates vary by programme. [CHECK: add the intake months] For the latest dates, contact the admissions team at info@saegis.ac.lk or call +94 770430000 / +94 117430000.',
                ],
            ],
            'Programmes' => [
                [
                    'q' => 'What levels of programmes does Saegis offer?',
                    'a' => 'Saegis Campus offers Certificate, Foundation, Undergraduate, Professional, Ministry and Postgraduate programmes across several study areas. Visit the Programmes menu to explore them.',
                ],
                [
                    'q' => 'Can I study part-time?',
                    'a' => '[CHECK: confirm which programmes offer part-time or weekend study] Please contact the admissions team for the options available for your chosen programme.',
                ],
            ],
            'Fees & Payments' => [
                [
                    'q' => 'How can I pay my fees?',
                    'a' => '[CHECK: list the accepted payment methods, e.g. bank deposit, card, online payment] Contact the accounts office if you need help with a payment.',
                ],
                [
                    'q' => 'Are scholarships or payment plans available?',
                    'a' => '[CHECK: confirm current scholarships and instalment options] For details, please contact the admissions team at info@saegis.ac.lk.',
                ],
            ],
            'Student Portal' => [
                [
                    'q' => 'How do I log in to the Student Portal?',
                    'a' => 'Click Student Portal at the top of the website and sign in with the username and password provided by the campus.',
                ],
                [
                    'q' => 'I forgot my password. What should I do?',
                    'a' => 'Please contact the campus support team at info@saegis.ac.lk with your student ID, and they will help you reset it. [CHECK: add a reset link if the portal has one]',
                ],
            ],
        ];

        return view('pages.faqs', compact('faqs'));
        
    }
}

