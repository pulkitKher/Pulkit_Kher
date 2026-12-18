<?php
// All page content lives here. Edit this file to update the site.
return [
    'name'     => 'Pulkit Kher',
    'role'     => 'AI/ML developer and final-year B.Tech CSE student',
    'headline' => 'I build AI that reads documents and watches cameras.',
    'summary'  => 'Final-year B.Tech CSE student at BIT Mesra, specializing in AI/ML, with hands-on experience building production-grade GenAI applications using LLMs, RAG pipelines and vector databases.',
    'seeking'  => 'Seeking SDE and AI/ML roles',

    'socials' => [
        ['icon' => 'linkedin', 'label' => 'LinkedIn', 'handle' => 'pulkit-kher', 'url' => 'https://www.linkedin.com/in/pulkit-kher-100314280/'],
        ['icon' => 'github', 'label' => 'GitHub', 'handle' => 'pulkitKher', 'url' => 'https://github.com/pulkitKher'],
        ['icon' => 'whatsapp', 'label' => 'WhatsApp', 'handle' => '+91 97845 15898', 'url' => 'https://wa.me/919784515898'],
        ['icon' => 'email', 'label' => 'Email', 'handle' => 'pulkitkher867@gmail.com', 'url' => 'mailto:pulkitkher867@gmail.com'],
    ],

    'experience' => [
        [
            'title'  => 'AI/ML Intern',
            'place'  => 'Tishitu',
            'period' => 'May 2026 – July 2026',
            'points' => [
                'Developed an AI-powered identity verification system using EasyOCR, OpenCV and GPT-4o-mini for Aadhaar and College ID data extraction, achieving 95%+ OCR accuracy.',
                'Built OCR-to-LLM pipelines that convert unstructured document text into structured JSON, reducing manual verification time by ~70%.',
                'Developed and deployed FastAPI-based REST APIs for real-time document processing and verification with <2s response time.',
            ],
        ],
    ],

    'projects' => [
        [
            'title'  => 'LexAI',
            'sub'    => 'AI-powered legal and financial document analyzer',
            'points' => [
                'Full-stack GenAI app that analyzes Indian legal documents (rental agreements, loan papers) and flags risk clauses using Gemini 2.5 Flash with structured JSON prompting.',
                'RAG pipeline (ChromaDB + LangChain) with a 3-layer OCR extraction stack (pdfplumber → PyMuPDF → EasyOCR), cutting API token usage by ~80%.',
                'Color-coded PDF risk reports via ReportLab; containerized with Docker, with 7 REST endpoints via FastAPI.',
            ],
            'tags'   => ['Gemini 2.5 Flash', 'LangChain', 'ChromaDB', 'FastAPI', 'Docker'],
        ],
        [
            'title'  => 'Rodent Detection',
            'sub'    => 'AI-based detection and prevention system',
            'points' => [
                'Real-time detection using YOLO-based computer vision, achieving 92% accuracy across 500+ test frames.',
                'Arduino hardware integrated with automated alerts via the Telegram API for instant notification.',
            ],
            'tags'   => ['YOLO', 'Arduino', 'Telegram API'],
        ],
        [
            'title'  => 'Document Reader',
            'sub'    => 'LLM-based web app using RAG',
            'points' => [
                'Document QA system with embedding-based vector search (FAISS) and LangChain, deployed via Flask.',
                'Handles documents of up to 50+ pages with sub-3s query response time.',
            ],
            'tags'   => ['RAG', 'FAISS', 'LangChain', 'Flask'],
        ],
    ],

    'skills' => [
        'Generative AI & NLP'   => ['Gemini', 'RAG', 'ChromaDB', 'FAISS', 'Prompt Engineering', 'LangChain', 'LangSmith'],
        'Machine Learning'      => ['Scikit-Learn', 'TensorFlow', 'Keras'],
        'Deep Learning'         => ['CNNs', 'RNNs', 'Transformers'],
        'Programming Languages' => ['C', 'Python', 'Java'],
        'Tools & Technologies'  => ['Git', 'FastAPI', 'Flask', 'OpenCV', 'Linux', 'Docker', 'ReportLab'],
        'Databases'             => ['MySQL'],
    ],

    'education' => [
        ['title' => 'B.Tech, Computer Science and Engineering', 'place' => 'BIT Mesra', 'period' => '2023 – 2027', 'result' => 'CGPA 8.19'],
        ['title' => 'Class 10 and Class 12', 'place' => 'St. Anselm Pink City Sr. Sec. School', 'period' => '', 'result' => '10th: 88.4%, 12th: 88%'],
    ],

    'responsibility' => [
        ['title' => 'Technical Committee, Society, BIT Mesra', 'period' => "Sep '23 – '24", 'text' => 'Organized events, designed visuals and executed 20+ online and campus campaigns.'],
        ['title' => 'TechVerse Club Coordinator, BIT Jaipur', 'period' => "Sep '23 – '24", 'text' => 'Led content strategy, sponsorship outreach and brand management.'],
    ],

    'achievements' => [
        'Selected among the top 5 teams from the institute for Smart India Hackathon (SIH 2024).',
        'Achieved 3rd place in the TechX technical event at BIT Jaipur.',
        'National Service Scheme (NSS) volunteer, Sep 2023 – Apr 2025.',
    ],
];
