import React, { useEffect, useState } from 'react';

type PageView = 'home' | 'privacy' | 'thank-you';
type ModalKind = 'exampleModal' | 'brochureModal' | 'pickupModal' | null;

interface LeadConfirmation {
  leadId: string;
  firstName: string;
  configuration: string;
  enquiryType: string;
  purchaseTimeline: string;
  submittedAt: string;
}

const PHONE_DISPLAY = '+91 92356 21921';
const PHONE_TEL = 'tel:+919235621921';
const WHATSAPP_HREF =
  'https://wa.me/919235621921?text=' +
  encodeURIComponent(
    'Hello, I would like to enquire about KSMB The Royal Retreat at Shalimar OneWorld, Lucknow.'
  );
const RERA_NUMBER = 'UPRERAPRJ957933/10/2025';
const UP_RERA_URL = 'https://www.up-rera.in/projects';
const OFFICIAL_KSMB_URL = 'https://ksmb.in/the_royal_retreat';
const LOCATION_SHORT = 'Shalimar OneWorld, Gomti Nagar Extension, Lucknow';
const LOCATION_FULL =
  'GH-07, Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow, Uttar Pradesh – 226010';
const MAP_QUERY_URL =
  'https://www.google.com/maps/search/?api=1&query=GH-07+Shalimar+OneWorld+Township+Gomti+Nagar+Extension+Lucknow+226010';
const MAP_EMBED_URL =
  'https://maps.google.com/maps?q=Shalimar+OneWorld,+Gomti+Nagar+Extension,+Lucknow+226010&t=&z=14&ie=UTF8&iwloc=&output=embed';

const HERO_SLIDES = [
  { src: '/assets/images/hero/slider-1.webp', alt: 'KSMB The Royal Retreat Lucknow - Front Elevation' },
  { src: '/assets/images/hero/about.webp', alt: 'KSMB The Royal Retreat Lucknow - Pool Courtyard Elevation' },
  { src: '/assets/images/gallery/gallery-1.webp', alt: 'KSMB The Royal Retreat Lucknow - Sky Garden & Balconies' },
];

const PROJECT_SPECS = [
  { value: '162', label: 'Luxury Residences', verified: true },
  { value: '3.6 Acres', label: 'Total Land Area', verified: false },
  { value: 'G+18 / S+18', label: 'Elevation Floors', verified: false },
  { value: '4 Blocks / 1 Building*', label: 'Tower Structure', verified: false },
  { value: 'Nov 2025', label: 'Project Launch', verified: false },
  { value: 'Dec 2030', label: 'Expected Possession', verified: false },
];

const PROJECT_FEATURES = [
  { number: '01', title: 'Large and Wide Balconies', detail: 'Generously proportioned private decks extending living spaces toward landscaped township greens.' },
  { number: '02', title: 'Double-Height Entrance Lobbies', detail: 'Refined arrival experience with soaring architectural proportions and curated reception lounges.' },
  { number: '03', title: 'Sky Garden on the 14th Level', detail: 'Elevated landscaped sanctuary positioned at the 14th level for open-sky calm and city vistas.' },
  { number: '04', title: 'Two Grand Clubhouses', detail: 'Dedicated social, wellness, and private gathering spaces (subject to final block/clubhouse verification).' },
  { number: '05', title: 'Landscaped Greens & Open Spaces', detail: 'Thoughtfully planned open-air lawns, shaded pathways, and calm botanical courts within the enclave.' },
  { number: '06', title: 'VRF Air-Conditioning in Flats', detail: 'Energy-efficient Variable Refrigerant Flow climate control engineered for multi-zone residential comfort.' },
  { number: '07', title: 'High-Speed Elevators', detail: 'Swift vertical circulation with dedicated passenger and service lift cores for reduced wait times.' },
  { number: '08', title: 'EV Charging Infrastructure', detail: 'Future-ready electric vehicle charging provisions integrated into residential parking bays.' },
  { number: '09', title: '24×7 CCTV Surveillance', detail: 'Continuous perimeter and common-area electronic monitoring supported by controlled entry.' },
  { number: '10', title: 'Premium Interior Finishes', detail: 'Selected natural-inspired surfaces, refined hardware, and durable architectural detailing.' },
];

const AMENITIES = [
  { id: 1, name: "Swimming Pool with Kids' Pool", category: 'wellness' },
  { id: 2, name: 'Gym', category: 'wellness' },
  { id: 3, name: 'Indoor Kids Zone', category: 'social' },
  { id: 4, name: 'Entertainment Area', category: 'social' },
  { id: 5, name: 'Cards Room', category: 'social' },
  { id: 6, name: 'Banquet Hall', category: 'social' },
  { id: 7, name: 'Business Lounge', category: 'social' },
  { id: 8, name: 'Yoga and Meditation Room', category: 'wellness' },
  { id: 9, name: 'Cricket Practice Pitch', category: 'sports' },
  { id: 10, name: 'Pickleball Court', category: 'sports' },
  { id: 11, name: 'Badminton Court', category: 'sports' },
  { id: 12, name: 'Kids Play Area', category: 'sports' },
  { id: 13, name: 'Jogging Trail', category: 'wellness' },
  { id: 14, name: 'CCTV Surveillance', category: 'security' },
  { id: 15, name: 'Parking', category: 'security' },
];

const GALLERY_ITEMS = [
  { title: 'Sky Garden & Curved Balcony Facade', caption: 'KSMB The Royal Retreat - Elevated 14th-level Sky Garden and balcony perspective.', category: 'Architecture', src: '/assets/images/gallery/gallery-1.webp' },
  { title: 'Aerial Township & Lake View', caption: 'Located inside Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow.', category: 'Township', src: '/assets/images/gallery/gallery-2.webp' },
  { title: 'Luxury Living Lounge Interior', caption: 'Contemporary living & entertaining suite concept.', category: 'Interiors', src: '/assets/images/gallery/gallery-3.webp' },
  { title: 'Twilight Elevation & Pool Courtyard', caption: 'Evening perspective featuring landscaped central greens and swimming pool.', category: 'Elevation', src: '/assets/images/hero/about.webp' },
  { title: 'Front Facade Panorama', caption: 'Full-width architectural elevation of KSMB The Royal Retreat.', category: 'Architecture', src: '/assets/images/hero/slider-1.webp' },
];

const CONFIGURATIONS = [
  {
    id: '3bhk-servant',
    title: '3 BHK + Servant',
    carpetArea: '1,558 sq. ft.',
    indicativePrice: '₹2.60 Cr*',
    floorPlanImg: '/assets/images/floor-plans/floor-plan-3bhk-servant-placeholder.svg',
    floorPlanAlt: '3 BHK + Servant residence floor plan schematic preview (1,558 sq. ft. carpet area)',
  },
  {
    id: '4bhk-servant',
    title: '4 BHK + Servant',
    carpetArea: '2,147 sq. ft.',
    indicativePrice: '₹3.40 Cr*',
    floorPlanImg: '/assets/images/floor-plans/floor-plan-4bhk-servant-placeholder.svg',
    floorPlanAlt: '4 BHK + Servant residence floor plan schematic preview (2,147 sq. ft. carpet area)',
  },
];

const LANDMARKS = [
  { landmark: 'Ekana International Cricket Stadium and Phoenix Palassio', time: '4 minutes' },
  { landmark: 'CG City Wetland', time: '7 minutes' },
  { landmark: 'Lulu Mall', time: '10 minutes' },
  { landmark: 'Medanta Hospital', time: '10 minutes' },
  { landmark: 'Ayodhya Road', time: '15 minutes' },
  { landmark: 'Lucknow Airport', time: '20 minutes' },
  { landmark: 'Hazratganj', time: '25 minutes' },
  { landmark: 'Charbagh Railway Station', time: '30 minutes' },
];

const FAQ_ITEMS = [
  { q: 'Where is KSMB The Royal Retreat located?', a: 'KSMB The Royal Retreat is located at GH-07, Shalimar OneWorld Township, Gomti Nagar Extension, Lucknow, Uttar Pradesh – 226010, with convenient connectivity near Amar Shaheed Path.' },
  { q: 'What configurations are available?', a: 'The residences featured on this page include spacious 3 BHK + Servant and 4 BHK + Servant apartments. Official project documentation also references select sky villa offerings; availability of specific layouts can be confirmed with our sales advisor.' },
  { q: 'What is the carpet area of the 3 BHK residence?', a: 'The 3 BHK + Servant configuration offers a carpet area of 1,558 sq. ft. (subject to confirmation against the final allotted unit plan).' },
  { q: 'What is the carpet area of the 4 BHK residence?', a: 'The 4 BHK + Servant configuration offers a carpet area of 2,147 sq. ft. (subject to confirmation against the final allotted unit plan).' },
  { q: 'What are the indicative prices?', a: 'Indicative starting prices are ₹2.60 Crore* for the 3 BHK + Servant residence and ₹3.40 Crore* for the 4 BHK + Servant residence. Indicative prices are subject to change and confirmation; final pricing, taxes, charges and availability will be confirmed by the sales team.' },
  { q: 'What amenities are available?', a: "Amenities include a Swimming Pool with Kids' Pool, Gym, Indoor Kids Zone, Entertainment Area, Cards Room, Banquet Hall, Business Lounge, Yoga and Meditation Room, Cricket Practice Pitch, Pickleball Court, Badminton Court, Kids Play Area, Jogging Trail, 24×7 CCTV Surveillance, and Resident Parking." },
  { q: 'Does the project have a clubhouse?', a: 'Yes. The project features dedicated clubhouse facilities for leisure, wellness, and private gatherings. Official KSMB project literature references two grand clubhouses, which is flagged for final verification against approved specifications.' },
  { q: 'What are the nearby landmarks?', a: 'Approximate developer-published travel times include Ekana International Cricket Stadium and Phoenix Palassio (4 mins), CG City Wetland (7 mins), Lulu Mall (10 mins), Medanta Hospital (10 mins), Ayodhya Road (15 mins), Lucknow Airport (20 mins), Hazratganj (25 mins), and Charbagh Railway Station (30 mins), subject to traffic conditions.' },
  { q: 'Can I request a brochure?', a: 'Yes. Select "Request Brochure" in any enquiry form or call +91 92356 21921 to receive the official project brochure.' },
  { q: 'Can I schedule a site visit?', a: 'Yes. You can book a private consultation and guided site visit using the Schedule Site Visit option or by calling +91 92356 21921.' },
  { q: 'What is the RERA number?', a: 'The project UP-RERA registration number is UPRERAPRJ957933/10/2025. Official registration details can be verified directly on the UP-RERA portal (https://www.up-rera.in/projects).' },
  { q: 'What is the expected possession date?', a: 'Based on supplied project details, the expected possession timeline is December 2030 (following a November 2025 launch). Please verify the statutory completion date directly against the UP-RERA registration certificate.' },
];

const CONFIG_OPTIONS = ['3 BHK + Servant', '4 BHK + Servant', 'Both / Need Guidance'];
const ENQUIRY_TYPES = ['Request Brochure', 'Request Price Details', 'Request Floor Plans', 'Schedule Site Visit', 'Request Callback'];
const TIMELINES = ['Immediately', 'Within 3 Months', 'Within 6 Months', 'Within 12 Months', 'Exploring Options'];

function normalizeIndianMobile(raw: string): string {
  let digits = raw.replace(/\D+/g, '');
  if (digits.length === 12 && digits.startsWith('91')) digits = digits.slice(2);
  else if (digits.length === 11 && digits.startsWith('0')) digits = digits.slice(1);
  return digits;
}

interface LeadFormProps {
  idPrefix: string;
  submitLabel: string;
  compact?: boolean;
  initialConfig?: string;
  initialType?: string;
  onSuccess: (lead: LeadConfirmation) => void;
  onOpenPrivacy: () => void;
}

function LeadForm({
  idPrefix,
  submitLabel,
  compact = false,
  initialConfig = CONFIG_OPTIONS[0],
  initialType = ENQUIRY_TYPES[0],
  onSuccess,
  onOpenPrivacy,
}: LeadFormProps) {
  const [fullName, setFullName] = useState('');
  const [mobile, setMobile] = useState('');
  const [email, setEmail] = useState('');
  const [consent, setConsent] = useState(false);
  const [errors, setErrors] = useState<Record<string, string>>({});

  function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    const nextErrors: Record<string, string> = {};
    if (fullName.trim().length < 2) {
      nextErrors.full_name = 'Please enter your full name (at least 2 characters).';
    }
    if (!/^[6-9]\d{9}$/.test(normalizeIndianMobile(mobile))) {
      nextErrors.mobile_number = 'Please enter a valid 10-digit Indian mobile number.';
    }
    if (email.trim() !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim())) {
      nextErrors.email = 'Please enter a valid email address.';
    }
    if (!consent) {
      nextErrors.consent = 'Please accept the Privacy Policy consent to proceed.';
    }
    setErrors(nextErrors);
    if (Object.keys(nextErrors).length > 0) return;

    const now = new Date();
    const leadId =
      'KSMB-' +
      now.toISOString().slice(0, 10).replace(/-/g, '') +
      '-' +
      Math.random().toString(16).slice(2, 8).toUpperCase();

    onSuccess({
      leadId,
      firstName: fullName.trim().split(/\s+/)[0] || fullName.trim(),
      configuration: initialConfig,
      enquiryType: initialType,
      purchaseTimeline: TIMELINES[0],
      submittedAt: now.toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' }),
    });
  }

  const inputClass = compact ? 'form-control' : 'form-control form-control-box';

  return (
    <form className="enquiry-form" onSubmit={handleSubmit} noValidate>
      <div className={compact ? '' : 'form-grid-two'}>
        <div className="form-group form-field">
          {!compact && (
            <label htmlFor={`${idPrefix}-name`} className="form-label-small">
              Full Name *
            </label>
          )}
          <input
            type="text"
            id={`${idPrefix}-name`}
            className={inputClass}
            placeholder="Enter Full Name *"
            value={fullName}
            onChange={(e) => {
              setFullName(e.target.value);
              setErrors((p) => ({ ...p, full_name: '' }));
            }}
            aria-invalid={Boolean(errors.full_name)}
            required
          />
          <span className="field-error" role="alert">{errors.full_name || ''}</span>
        </div>

        <div className="form-group form-field">
          {!compact && (
            <label htmlFor={`${idPrefix}-phone`} className="form-label-small">
              Mobile Number *
            </label>
          )}
          <input
            type="tel"
            id={`${idPrefix}-phone`}
            className={inputClass}
            placeholder="Enter Mobile No. *"
            value={mobile}
            onChange={(e) => {
              setMobile(e.target.value);
              setErrors((p) => ({ ...p, mobile_number: '' }));
            }}
            aria-invalid={Boolean(errors.mobile_number)}
            required
          />
          <span className="field-error" role="alert">{errors.mobile_number || ''}</span>
        </div>
      </div>

      <div className="form-group form-field">
        {!compact && (
          <label htmlFor={`${idPrefix}-email`} className="form-label-small">
            Email Address (Optional)
          </label>
        )}
        <input
          type="email"
          id={`${idPrefix}-email`}
          className={inputClass}
          placeholder="Enter Email Address (Optional)"
          value={email}
          onChange={(e) => {
            setEmail(e.target.value);
            setErrors((p) => ({ ...p, email: '' }));
          }}
          aria-invalid={Boolean(errors.email)}
        />
        <span className="field-error" role="alert">{errors.email || ''}</span>
      </div>

      <div className="form-field form-consent">
        <label className="checkbox-label">
          <input
            type="checkbox"
            checked={consent}
            onChange={(e) => {
              setConsent(e.target.checked);
              setErrors((p) => ({ ...p, consent: '' }));
            }}
            required
          />
          <span>
            I consent to receive project updates via Call, SMS, WhatsApp, or Email and accept the{' '}
            <a
              href="#privacy-policy"
              className="inline-policy-link"
              onClick={(e) => {
                e.preventDefault();
                onOpenPrivacy();
              }}
            >
              Privacy Policy
            </a>.
          </span>
        </label>
        <span className="field-error" role="alert">{errors.consent || ''}</span>
      </div>

      <button type="submit" className="btn-dark-solid btn-block">
        {submitLabel}
      </button>
    </form>
  );
}

function AmenityIcon({ category }: { category: string }) {
  if (category === 'wellness') {
    return (
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
      </svg>
    );
  }
  if (category === 'sports') {
    return (
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
        <circle cx="12" cy="12" r="9" />
        <path d="M3.6 9h16.8M3.6 15h16.8" />
      </svg>
    );
  }
  if (category === 'social') {
    return (
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" />
        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
      </svg>
    );
  }
  return (
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
      <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
    </svg>
  );
}

export default function App() {
  const [view, setView] = useState<PageView>('home');
  const [isSticky, setIsSticky] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [heroSlide, setHeroSlide] = useState(0);
  const [readMore, setReadMore] = useState(false);
  const [amenityFilter, setAmenityFilter] = useState('all');
  const [galleryOffset, setGalleryOffset] = useState(0);
  const [isMobileView, setIsMobileView] = useState(
    () => (typeof window !== 'undefined' ? window.innerWidth <= 991 : false)
  );
  const [lightboxIndex, setLightboxIndex] = useState<number | null>(null);
  const [openFaq, setOpenFaq] = useState<number | null>(0);
  const [activeModal, setActiveModal] = useState<ModalKind>(null);
  const [modalConfig, setModalConfig] = useState(CONFIG_OPTIONS[0]);
  const [modalType, setModalType] = useState(ENQUIRY_TYPES[0]);
  const [lastLead, setLastLead] = useState<LeadConfirmation | null>(null);

  useEffect(() => {
    const onScroll = () => setIsSticky(window.scrollY > 36);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    const onResize = () => setIsMobileView(window.innerWidth <= 991);
    onResize();
    window.addEventListener('resize', onResize);
    return () => window.removeEventListener('resize', onResize);
  }, []);

  useEffect(() => {
    const timer = setInterval(() => {
      setHeroSlide((s) => (s + 1) % HERO_SLIDES.length);
    }, 6000);
    return () => clearInterval(timer);
  }, []);

  useEffect(() => {
    document.body.classList.toggle('modal-open', activeModal !== null);
    document.body.classList.toggle('lightbox-open', lightboxIndex !== null);

    function onKeyDown(e: KeyboardEvent) {
      if (e.key === 'Escape') {
        setActiveModal(null);
        setLightboxIndex(null);
      } else if (lightboxIndex !== null && e.key === 'ArrowLeft') {
        setLightboxIndex((i) => (i === null ? null : (i - 1 + GALLERY_ITEMS.length) % GALLERY_ITEMS.length));
      } else if (lightboxIndex !== null && e.key === 'ArrowRight') {
        setLightboxIndex((i) => (i === null ? null : (i + 1) % GALLERY_ITEMS.length));
      }
    }
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [activeModal, lightboxIndex]);

  function navigateSection(id: string) {
    setMobileMenuOpen(false);
    if (view !== 'home') {
      setView('home');
      setTimeout(() => document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' }), 60);
    } else {
      document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
    }
  }

  function openModal(kind: ModalKind, cfg = CONFIG_OPTIONS[0], type = ENQUIRY_TYPES[0]) {
    setModalConfig(cfg);
    setModalType(type);
    setActiveModal(kind);
  }

  function handleSuccess(lead: LeadConfirmation) {
    setActiveModal(null);
    setLastLead(lead);
    setView('thank-you');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function openLegalView(next: PageView) {
    setActiveModal(null);
    setMobileMenuOpen(false);
    setView(next);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  const visibleAmenities =
    amenityFilter === 'all' ? AMENITIES : AMENITIES.filter((a) => a.category === amenityFilter);

  const perView = isMobileView ? 1 : 3;
  const visibleGallery = Array.from({ length: Math.min(perView, GALLERY_ITEMS.length) }, (_, i) => {
    const idx = (galleryOffset + i) % GALLERY_ITEMS.length;
    return { item: GALLERY_ITEMS[idx], realIndex: idx };
  });

  return (
    <div className={view === 'home' ? 'page-home' : 'page-inner'}>
      <a className="skip-link" href="#main-content">Skip to main content</a>

      {/* Header */}
      <header className={`main-header ${isSticky ? 'is-sticky' : ''}`} id="myHeader">
        <div className="container">
          <nav className="navbar" aria-label="Primary Navigation">
            <a
              className="navbar-brand"
              href="#top"
              onClick={(e) => {
                e.preventDefault();
                openLegalView('home');
              }}
            >
              <img src="/assets/images/hero/logo.webp" alt="KSMB The Royal Retreat" width={200} height={49} />
            </a>

            <div className="navbar-mobile-controls">
              <button
                type="button"
                className="brochure-pill-btn"
                onClick={() => openModal('brochureModal', CONFIG_OPTIONS[0], 'Request Brochure')}
              >
                <span>Brochure</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                  <polyline points="7 10 12 15 17 10" />
                  <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
              </button>
              <button
                className="navbar-toggler"
                type="button"
                aria-expanded={mobileMenuOpen}
                aria-label="Toggle navigation"
                onClick={() => setMobileMenuOpen((v) => !v)}
              >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <line x1="3" y1="6" x2="21" y2="6" />
                  <line x1="3" y1="12" x2="21" y2="12" />
                  <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
              </button>
            </div>

            <div className={`navbar-collapse ${mobileMenuOpen ? 'is-open' : ''}`} id="navbarSupportedContent">
              <ul className="navbar-nav">
                {[
                  ['overview', 'Overview'],
                  ['amenities', 'Amenities'],
                  ['gallery', 'Gallery'],
                  ['price', 'Price'],
                  ['floor-plan', 'Floor Plans'],
                  ['location', 'Location'],
                  ['faq', 'FAQ'],
                ].map(([id, label]) => (
                  <li key={id} className="nav-item">
                    <a
                      className="nav-link"
                      href={`#${id}`}
                      onClick={(e) => {
                        e.preventDefault();
                        navigateSection(id);
                      }}
                    >
                      {label}
                    </a>
                  </li>
                ))}
              </ul>

              <div className="navbar-actions">
                <button
                  type="button"
                  className="brochure-pill-btn"
                  onClick={() => openModal('brochureModal', CONFIG_OPTIONS[0], 'Request Brochure')}
                >
                  <span>Brochure</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                  </svg>
                </button>
                <a href={PHONE_TEL} className="header-phone-link">{PHONE_DISPLAY}</a>
              </div>
            </div>
          </nav>
        </div>
      </header>

      {view === 'home' && (
        <main id="main-content">
          {/* 1. Hero Section */}
          <section className="hero" id="top" aria-label="Project Introduction">
            <div className="hero-carousel">
              <div className="hero-slides">
                {HERO_SLIDES.map((slide, idx) => (
                  <figure key={slide.src} className={`hero-slide ${idx === heroSlide ? 'is-active' : ''}`}>
                    <img src={slide.src} alt={slide.alt} width={1600} height={900} />
                  </figure>
                ))}
              </div>

              <button
                type="button"
                className="hero-arrow-btn prev"
                aria-label="Previous slide"
                onClick={() => setHeroSlide((s) => (s - 1 + HERO_SLIDES.length) % HERO_SLIDES.length)}
              >
                <img src="/assets/images/hero/left-arrow.svg" alt="" aria-hidden="true" />
              </button>
              <button
                type="button"
                className="hero-arrow-btn next"
                aria-label="Next slide"
                onClick={() => setHeroSlide((s) => (s + 1) % HERO_SLIDES.length)}
              >
                <img src="/assets/images/hero/right-arrow.svg" alt="" aria-hidden="true" />
              </button>

              <div className="hero-dots" aria-label="Hero slide selectors">
                {HERO_SLIDES.map((s, idx) => (
                  <button
                    key={s.src}
                    type="button"
                    className={`hero-dot ${idx === heroSlide ? 'is-active' : ''}`}
                    aria-label={`Show slide ${idx + 1}`}
                    onClick={() => setHeroSlide(idx)}
                  />
                ))}
              </div>
            </div>

            <div className="form-content">
              <h1 className="banner-title">KSMB THE ROYAL RETREAT</h1>
              <p className="banner-location">{LOCATION_SHORT}</p>
              <div className="rera_box">
                UP-RERA No. : <strong>{RERA_NUMBER}</strong>
              </div>
              <p className="banner-config-heading">3 BHK + Servant &amp; 4 BHK + Servant</p>
              <p className="banner-price-tag tabular-nums">Starts ₹2.60 Cr*</p>
              <h2 className="form-heading">Request Instant Callback</h2>

              <LeadForm
                idPrefix="hero"
                submitLabel="Request A Callback"
                compact
                initialConfig="3 BHK + Servant"
                initialType="Request Callback"
                onSuccess={handleSuccess}
                onOpenPrivacy={() => openLegalView('privacy')}
              />
            </div>
          </section>

          {/* 2. Highlights Strip */}
          <section className="highlights-band" id="highlights" aria-labelledby="highlights-heading">
            <div className="container">
              <h2 className="sr-only" id="highlights-heading">Key Project Highlights</h2>
              <div className="highlights-strip">
                {PROJECT_SPECS.map((spec) => (
                  <article key={spec.label} className={`highlight-card ${spec.verified ? 'is-verified' : ''}`}>
                    <p className="highlight-value tabular-nums">{spec.value}</p>
                    <p className="highlight-label">{spec.label}</p>
                    <p className="highlight-flag">{spec.verified ? 'Confirmed' : 'To Be Verified'}</p>
                  </article>
                ))}
              </div>
              <p className="verification-footnote">
                <strong>Specification Notice:</strong> Official KSMB literature (
                <a href={OFFICIAL_KSMB_URL} target="_blank" rel="noopener noreferrer" className="inline-policy-link">
                  ksmb.in/the_royal_retreat
                </a>
                ) mentions 162 apartments across 4 blocks (S+18 floors), 6 sky villas &amp; 2 clubhouses, while supplied project documentation specifies 1 building (G+18 floors), 3.6 acres, Nov 2025 launch &amp; Dec 2030 expected possession. Structural figures remain editable for final UP-RERA verification.
              </p>
            </div>
          </section>

          {/* 3. Overview */}
          <section className="section-block section-surface-white" id="overview" aria-labelledby="overview-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Overview</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="overview-heading">
                KSMB The Royal Retreat, Gomti Nagar Extension, Lucknow
              </h3>

              <div className="overview-grid">
                <div className="overview-copy">
                  <p>
                    KSMB The Royal Retreat is an ultra-luxury residential address nestled inside Shalimar OneWorld Township at GH-07, Gomti Nagar Extension, Lucknow. Designed for discerning families seeking spacious residences near Amar Shaheed Path, the development offers expansive 3 BHK + Servant (1,558 sq. ft. carpet area) and 4 BHK + Servant (2,147 sq. ft. carpet area) homes.
                  </p>
                  <p>
                    Featuring wide private balconies, double-height entrance lobbies, an elevated 14th-level Sky Garden, VRF air-conditioning provisions, and curated clubhouse amenities, every detail blends refined architectural character with peaceful landscaped open spaces.
                  </p>

                  {readMore && (
                    <div className="read-more-extra">
                      <p>
                        Surrounded by established social infrastructure including Ekana International Cricket Stadium, Phoenix Palassio Mall, Medanta Hospital, and CG City Wetland, residents enjoy effortless connectivity across Lucknow while living inside a gated residential sanctuary.
                      </p>
                      <p>
                        The development carries UP-RERA registration <strong>{RERA_NUMBER}</strong>. Indicative residences begin at ₹2.60 Crore* for 3 BHK + Servant and ₹3.40 Crore* for 4 BHK + Servant apartments.
                      </p>
                    </div>
                  )}

                  <button
                    type="button"
                    className="read-more-btn"
                    aria-expanded={readMore}
                    onClick={() => setReadMore((v) => !v)}
                  >
                    {readMore ? 'Read Less' : 'Read More'}
                  </button>

                  <div className="overview-actions">
                    <button
                      type="button"
                      className="btn-dark-solid"
                      onClick={() => openModal('brochureModal', '3 BHK + Servant', 'Request Brochure')}
                    >
                      Download Brochure
                    </button>
                    <button
                      type="button"
                      className="btn-outline-dark"
                      onClick={() => openModal('pickupModal', '3 BHK + Servant', 'Schedule Site Visit')}
                    >
                      Schedule Site Visit
                    </button>
                  </div>
                </div>

                <div>
                  <figure className="abt_img">
                    <img
                      src="/assets/images/hero/about.webp"
                      alt="KSMB The Royal Retreat twilight facade and swimming pool courtyard"
                      width={1200}
                      height={900}
                      loading="lazy"
                    />
                  </figure>
                </div>
              </div>
            </div>
          </section>

          {/* 4. Features & Connectivity */}
          <section className="section-block section-surface-gray" id="features" aria-labelledby="features-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Highlights</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="features-heading">
                Project Features &amp; Connectivity Highlights
              </h3>

              <div className="features-strip-grid">
                {PROJECT_FEATURES.map((f) => (
                  <article key={f.number} className="feature-row-card">
                    <span className="feature-num tabular-nums">{f.number}</span>
                    <div>
                      <h4>{f.title}</h4>
                      <p>{f.detail}</p>
                    </div>
                  </article>
                ))}
              </div>

              <div className="connectivity-grid">
                <div className="table-grid-card">
                  <table>
                    <thead>
                      <tr>
                        <th>Key Landmark / Destination</th>
                        <th>Approx. Drive Time*</th>
                      </tr>
                    </thead>
                    <tbody>
                      {LANDMARKS.map((l) => (
                        <tr key={l.landmark}>
                          <td>{l.landmark}</td>
                          <td className="tabular-nums"><strong>{l.time}</strong></td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>

                <div className="connectivity-summary-box">
                  <h4>Why Choose Gomti Nagar Extension?</h4>
                  <ul>
                    <li>Located within the integrated Shalimar OneWorld Township near Amar Shaheed Path.</li>
                    <li>4 minutes from Ekana International Cricket Stadium &amp; Phoenix Palassio Mall.</li>
                    <li>10 minutes from Medanta Hospital &amp; Lulu Mall Lucknow.</li>
                    <li>Seamless signal-free access toward Lucknow Airport (20 mins).</li>
                  </ul>
                  <p className="connectivity-note">*Approximate developer-published travel times, subject to traffic conditions.</p>
                </div>
              </div>
            </div>
          </section>

          {/* 5. Amenities */}
          <section className="section-block section-surface-white" id="amenities" aria-labelledby="amenities-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Amenities</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="amenities-heading">
                15 Curated Lifestyle &amp; Club Facilities
              </h3>

              <div className="filter-bar" role="tablist" aria-label="Filter amenities by category">
                {[
                  ['all', 'All Amenities (15)'],
                  ['wellness', 'Wellness & Leisure'],
                  ['sports', 'Sports & Outdoors'],
                  ['social', 'Social & Business'],
                  ['security', 'Security & Parking'],
                ].map(([key, label]) => (
                  <button
                    key={key}
                    type="button"
                    role="tab"
                    aria-selected={amenityFilter === key}
                    className={`filter-btn ${amenityFilter === key ? 'is-active' : ''}`}
                    onClick={() => setAmenityFilter(key)}
                  >
                    {label}
                  </button>
                ))}
              </div>

              <div className="amenities-grid">
                {visibleAmenities.map((a) => (
                  <article key={a.id} className="our_aminities_box">
                    <span className="amenity-icon" aria-hidden="true">
                      <AmenityIcon category={a.category} />
                    </span>
                    <h4>{a.name}</h4>
                  </article>
                ))}
              </div>
            </div>
          </section>

          {/* 6. Gallery */}
          <section className="section-block section-surface-gray" id="gallery" aria-labelledby="gallery-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Gallery</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="gallery-heading">
                Architectural Perspectives &amp; Lifestyle Views
              </h3>

              <div className="gallery-wrapper">
                <div className="gallery-track">
                  {visibleGallery.map(({ item, realIndex }) => (
                    <figure key={item.title} className="gallery-card">
                      <button
                        type="button"
                        className="gallery-trigger"
                        onClick={() => setLightboxIndex(realIndex)}
                      >
                        <img src={item.src} alt={`${item.title} - ${item.caption}`} width={1200} height={900} loading="lazy" />
                        <div className="gallery-caption-bar">
                          <span className="gallery-title-text">{item.title}</span>
                          <span className="gallery-cat-badge">{item.category}</span>
                        </div>
                      </button>
                    </figure>
                  ))}
                </div>

                <div className="gallery-controls">
                  <span className="price-disclaimer">Click any photograph to enlarge in full-screen gallery mode.</span>
                  <div className="gallery-nav-group">
                    <button
                      type="button"
                      className="gallery-arrow-btn"
                      aria-label="Previous gallery photos"
                      onClick={() => setGalleryOffset((o) => (o - 1 + GALLERY_ITEMS.length) % GALLERY_ITEMS.length)}
                    >
                      <img src="/assets/images/hero/left-arrow.svg" alt="" aria-hidden="true" />
                    </button>
                    <button
                      type="button"
                      className="gallery-arrow-btn"
                      aria-label="Next gallery photos"
                      onClick={() => setGalleryOffset((o) => (o + 1) % GALLERY_ITEMS.length)}
                    >
                      <img src="/assets/images/hero/right-arrow.svg" alt="" aria-hidden="true" />
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </section>

          {/* 7. Call to Action */}
          <section className="call-action" aria-label="Consultation Call to Action">
            <div className="container">
              <div className="call-action-grid">
                <div>
                  <h2>Looking for Your Dream Luxury Residence?</h2>
                  <p>Connect with our dedicated advisory team to receive priority unit availability, detailed payment plans &amp; private site visit scheduling.</p>
                  <div className="overview-actions">
                    <button
                      type="button"
                      className="btn-dark-solid"
                      onClick={() => openModal('exampleModal', '3 BHK + Servant', 'Request Callback')}
                    >
                      Enquire Now
                    </button>
                    <button
                      type="button"
                      className="btn-outline-dark"
                      onClick={() => openModal('pickupModal', '3 BHK + Servant', 'Schedule Site Visit')}
                    >
                      Book Free Site Visit
                    </button>
                  </div>
                </div>
                <div className="call-action-media">
                  <img
                    src="/assets/images/hero/mobile.webp"
                    alt="Speak directly with KSMB The Royal Retreat Sales Advisor"
                    width={240}
                    height={220}
                    loading="lazy"
                  />
                </div>
              </div>
            </div>
          </section>

          {/* 8. Price List */}
          <section className="section-block section-surface-white" id="price" aria-labelledby="price-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Price List</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="price-heading">
                Indicative Price Plan &amp; Cost Sheet
              </h3>

              <div className="price-grid">
                <div>
                  <div className="table-responsive-wrap">
                    <table className="table-custom">
                      <thead>
                        <tr>
                          <th>Configuration</th>
                          <th>Carpet Area</th>
                          <th>Indicative Price</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        {CONFIGURATIONS.map((cfg) => (
                          <tr key={cfg.id}>
                            <td><strong>{cfg.title}</strong></td>
                            <td className="tabular-nums">{cfg.carpetArea}</td>
                            <td className="tabular-nums"><strong>{cfg.indicativePrice}</strong></td>
                            <td>
                              <button
                                type="button"
                                className="btn-dark-solid"
                                onClick={() => openModal('exampleModal', cfg.title, 'Request Price Details')}
                              >
                                Price Breakup
                              </button>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                  <p className="price-disclaimer">
                    *Indicative prices are subject to change and confirmation. Final pricing, taxes, charges and availability will be confirmed by the sales team.
                  </p>
                </div>

                <div className="plan-box">
                  <img
                    src="/assets/images/floor-plans/costing.jpeg"
                    alt="KSMB The Royal Retreat Cost Sheet & Payment Schedule Preview"
                    width={600}
                    height={360}
                    loading="lazy"
                  />
                  <div className="plan-box-overlay">
                    <button
                      type="button"
                      className="plan-box-trigger"
                      onClick={() => openModal('exampleModal', '3 BHK + Servant', 'Request Price Details')}
                    >
                      Request Complete Cost Sheet
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </section>

          {/* 9. Floor Plans */}
          <section className="section-block section-surface-gray" id="floor-plan" aria-labelledby="floor-plans-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Floor Plans</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="floor-plans-heading">
                Spacious 3 &amp; 4 BHK + Servant Unit Layouts
              </h3>

              <div className="floor-plans-grid">
                {CONFIGURATIONS.map((cfg) => (
                  <article key={cfg.id} className="floor-plan-card">
                    <div className="floor-plan-preview">
                      <img src={cfg.floorPlanImg} alt={cfg.floorPlanAlt} width={1200} height={800} loading="lazy" />
                      <div className="plan-box-overlay">
                        <button
                          type="button"
                          className="plan-box-trigger"
                          onClick={() => openModal('exampleModal', cfg.title, 'Request Floor Plans')}
                        >
                          View {cfg.title} Plan
                        </button>
                      </div>
                    </div>
                    <div className="floor-plan-info">
                      <div>
                        <h4>{cfg.title}</h4>
                        <p className="floor-plan-meta tabular-nums">
                          Carpet Area: <strong>{cfg.carpetArea}</strong> · Starts {cfg.indicativePrice}
                        </p>
                      </div>
                      <button
                        type="button"
                        className="btn-outline-dark"
                        onClick={() => openModal('exampleModal', cfg.title, 'Request Floor Plans')}
                      >
                        Request Plan
                      </button>
                    </div>
                  </article>
                ))}
              </div>
            </div>
          </section>

          {/* 10. Location Map */}
          <section className="section-block section-surface-white" id="location" aria-labelledby="location-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Location Map</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="location-heading">
                Prime Address in Shalimar OneWorld, Gomti Nagar Extension
              </h3>

              <div className="location-grid">
                <div className="location-details-box">
                  <div className="location-address-card">
                    <strong>Registered Site Address</strong>
                    <p>{LOCATION_FULL}</p>
                  </div>
                  <ul className="location-points">
                    {LANDMARKS.map((l) => (
                      <li key={l.landmark}>
                        <span>{l.landmark}</span>
                        <span className="landmark-time tabular-nums">{l.time}</span>
                      </li>
                    ))}
                  </ul>
                  <div className="overview-actions">
                    <a href={MAP_QUERY_URL} target="_blank" rel="noopener noreferrer" className="btn-dark-solid">
                      Open in Google Maps
                    </a>
                    <button
                      type="button"
                      className="btn-outline-dark"
                      onClick={() => openModal('pickupModal', '3 BHK + Servant', 'Schedule Site Visit')}
                    >
                      Book Site Visit
                    </button>
                  </div>
                </div>

                <div className="map-frame-box">
                  <iframe
                    src={MAP_EMBED_URL}
                    title="Location Map - KSMB The Royal Retreat"
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                    allowFullScreen
                  />
                </div>
              </div>
            </div>
          </section>

          {/* 11. Developer */}
          <section className="section-block section-surface-gray" id="developer" aria-labelledby="developer-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>About Developer</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="developer-heading">
                KSMB Group (K.S.M. Bashir Mohd. &amp; Sons) / Z.M. Enterprises Pvt. Ltd.
              </h3>

              <div className="developer-grid">
                <div>
                  <figure className="abt_img">
                    <img
                      src="/assets/images/gallery/gallery-2.webp"
                      alt="KSMB The Royal Retreat aerial township view in Shalimar OneWorld"
                      width={1200}
                      height={900}
                      loading="lazy"
                    />
                  </figure>
                </div>

                <div className="overview-copy">
                  <p>
                    Backed by <strong>KSMB Group (K.S.M. Bashir Mohd. &amp; Sons) / Z.M. Enterprises Pvt. Ltd.</strong>, KSMB The Royal Retreat draws on over seven decades of engineering, infrastructure, and large-scale civil construction excellence across India.
                  </p>
                  <div className="developer-stats-grid">
                    <div className="dev-stat-card">
                      <span className="dev-stat-num tabular-nums">75+</span>
                      <span className="dev-stat-label">Years Legacy</span>
                    </div>
                    <div className="dev-stat-card">
                      <span className="dev-stat-num tabular-nums">30</span>
                      <span className="dev-stat-label">Cities</span>
                    </div>
                    <div className="dev-stat-card">
                      <span className="dev-stat-num tabular-nums">7</span>
                      <span className="dev-stat-label">States</span>
                    </div>
                    <div className="dev-stat-card">
                      <span className="dev-stat-num tabular-nums">500+</span>
                      <span className="dev-stat-label">Projects</span>
                    </div>
                  </div>
                  <p className="verification-footnote">
                    Legacy figures reflect corporate disclosures on ksmb.in and require final verification prior to ad publication. · Official UP-RERA portal:{' '}
                    <a href={UP_RERA_URL} target="_blank" rel="noopener noreferrer" className="inline-policy-link">
                      up-rera.in/projects
                    </a>.
                  </p>
                </div>
              </div>
            </div>
          </section>

          {/* 12. FAQ */}
          <section className="section-block section-surface-white" id="faq" aria-labelledby="faq-heading">
            <div className="container container-narrow">
              <div className="section-tab-row">
                <h2>FAQ</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="faq-heading">
                Frequently Asked Questions
              </h3>

              <div className="accordion">
                {FAQ_ITEMS.map((faq, idx) => {
                  const isOpen = openFaq === idx;
                  return (
                    <div key={faq.q} className="accordion-item">
                      <button
                        type="button"
                        className="accordion-trigger"
                        aria-expanded={isOpen}
                        onClick={() => setOpenFaq(isOpen ? null : idx)}
                      >
                        <span>{idx + 1}. {faq.q}</span>
                        <span className="accordion-icon" aria-hidden="true" />
                      </button>
                      <div className="accordion-panel" hidden={!isOpen}>
                        <p>{faq.a}</p>
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>
          </section>

          {/* 13. Bottom Contact Section */}
          <section className="section-block section-surface-gray" id="enquiry" aria-labelledby="enquiry-heading">
            <div className="container">
              <div className="section-tab-row">
                <h2>Contact Us</h2>
                <div className="devider" aria-hidden="true" />
              </div>
              <h3 className="title-heading" id="enquiry-heading">
                Schedule Your Private Site Visit &amp; Consultation
              </h3>

              <div className="contact-layout">
                <div className="contact-info-box">
                  <h3>Direct Property Advisory Desk</h3>
                  <p>Speak directly with our senior sales advisor for unit availability, official brochures, floor plans, or private site visits at Shalimar OneWorld.</p>
                  <div className="contact-channel-item">
                    <span className="contact-channel-label">Call Directly</span>
                    <a href={PHONE_TEL} className="contact-channel-value tabular-nums">{PHONE_DISPLAY}</a>
                  </div>
                  <div className="contact-channel-item">
                    <span className="contact-channel-label">WhatsApp Instant Support</span>
                    <a href={WHATSAPP_HREF} target="_blank" rel="noopener noreferrer" className="contact-channel-value tabular-nums">{PHONE_DISPLAY}</a>
                  </div>
                  <div className="contact-channel-item">
                    <span className="contact-channel-label">UP-RERA Registration</span>
                    <span className="contact-channel-value tabular-nums">{RERA_NUMBER}</span>
                  </div>
                  <div className="contact-channel-item">
                    <span className="contact-channel-label">Site Location</span>
                    <span>{LOCATION_FULL}</span>
                  </div>
                </div>

                <div className="contact-form-card">
                  <LeadForm
                    idPrefix="main"
                    submitLabel="Request A Private Consultation"
                    initialConfig="3 BHK + Servant"
                    initialType="Request Brochure"
                    onSuccess={handleSuccess}
                    onOpenPrivacy={() => openLegalView('privacy')}
                  />
                </div>
              </div>
            </div>
          </section>
        </main>
      )}

      {/* Thank You View */}
      {view === 'thank-you' && (
        <main id="main-content" className="legal-page">
          <section className="legal-hero">
            <div className="container container-narrow">
              <h1 className="legal-title">{lastLead ? 'Enquiry Confirmed' : 'Advisory Consultation Desk'}</h1>
              <p className="legal-meta">KSMB The Royal Retreat · {LOCATION_SHORT}</p>
            </div>
          </section>
          <section className="section-block section-surface-white">
            <div className="container container-narrow">
              <div className="thank-you-card">
                <p className="thank-you-message">
                  Thank you for your interest in KSMB The Royal Retreat. Our property advisor will connect with you shortly.
                </p>
                {lastLead && (
                  <dl className="thank-you-summary">
                    <div className="spec-pair"><dt>Reference ID</dt><dd className="tabular-nums">{lastLead.leadId}</dd></div>
                    <div className="spec-pair"><dt>Applicant</dt><dd>{lastLead.firstName}</dd></div>
                    <div className="spec-pair"><dt>Preferred Configuration</dt><dd>{lastLead.configuration}</dd></div>
                    <div className="spec-pair"><dt>Enquiry Type</dt><dd>{lastLead.enquiryType}</dd></div>
                    <div className="spec-pair"><dt>Purchase Timeline</dt><dd>{lastLead.purchaseTimeline}</dd></div>
                    <div className="spec-pair"><dt>Recorded At</dt><dd className="tabular-nums">{lastLead.submittedAt}</dd></div>
                  </dl>
                )}
                <div className="thank-you-actions">
                  <a href={PHONE_TEL} className="btn-dark-solid">Call {PHONE_DISPLAY}</a>
                  <a href={WHATSAPP_HREF} target="_blank" rel="noopener noreferrer" className="btn-outline-dark">WhatsApp Advisory</a>
                  <button type="button" className="btn-outline-dark" onClick={() => openLegalView('home')}>Return to Project Home</button>
                </div>
              </div>
            </div>
          </section>
        </main>
      )}

      {/* Privacy Policy View */}
      {view === 'privacy' && (
        <main id="main-content" className="legal-page">
          <section className="legal-hero">
            <div className="container container-narrow">
              <h1 className="legal-title">Privacy Policy</h1>
              <p className="legal-meta">KSMB The Royal Retreat · {RERA_NUMBER}</p>
            </div>
          </section>
          <section className="section-block section-surface-white">
            <div className="container container-narrow legal-prose">
              <h2>1. Overview &amp; Data Collection</h2>
              <p>
                We collect your Full Name, Mobile Number, optional Email Address, and property preferences solely to provide brochures, floor plans, indicative pricing, and private site visits for KSMB The Royal Retreat ({LOCATION_FULL}). This website is managed by an authorized channel partner (GreenNest Realtors) managed by Realty Experts (Agent RERA: UPRERAAGT000016/07/2025).
              </p>
              <h2>2. Consent &amp; Opt-Out</h2>
              <p>
                By submitting an enquiry form and ticking the consent box, you authorize our sales advisors to reach you via Call, SMS, WhatsApp, or Email. You can withdraw consent anytime by calling {PHONE_DISPLAY}.
              </p>
              <p className="legal-back-link">
                <button type="button" className="btn-dark-solid" onClick={() => openLegalView('home')}>
                  Return to Project Home
                </button>
              </p>
            </div>
          </section>
        </main>
      )}

      {/* Footer */}
      <footer className="footer" id="footer">
        <div className="container">
          <div className="footer-grid">
            <div>
              <p>
                <strong>Disclaimer :</strong> The information provided on this website is intended exclusively for informational purposes and should not be construed as an offer of services. Pricing information presented is subject to alteration without advance notification, and availability is not guaranteed. Images showcased are for representational purposes only.
              </p>
              <p>
                This website is managed by an authorized channel partner (GreenNest Realtors) managed by Realty Experts.
              </p>
              <p>
                <strong>Agent RERA: UPRERAAGT000016/07/2025</strong>
              </p>
              <p>
                We may share your contact details with RERA-registered developers/advisors for subsequent communication regarding your enquiry for <strong>KSMB The Royal Retreat</strong>.
              </p>
            </div>
            <div>
              <div className="footer-partner-highlight">
                <span className="footer-partner-kicker">Authorized Channel Partner</span>
                <p className="footer-partner-title">
                  <strong>GreenNest Realtors</strong>{' '}
                  <span className="footer-partner-tagline">- Selective Homes. Exclusive Living</span>
                </p>
                <p className="footer-partner-meta">
                  Managed by <strong>Realty Experts</strong>
                  <br />
                  Agent RERA: <strong>UPRERAAGT000016/07/2025</strong>
                  <br />
                  FF 27 River View Arcade, Gomtinagar Extension, Lucknow (UP) 226010
                </p>
                <a
                  href="https://greennestrealtors.com/"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="footer-partner-cta"
                >
                  Visit Main Website: greennestrealtors.com &rarr;
                </a>
              </div>

              <div className="footer-rera-summary">
                <p className="footer-meta-title">Project Registration &amp; Site Address</p>
                <p><strong>KSMB The Royal Retreat</strong></p>
                <p>{LOCATION_FULL}</p>
                <p>
                  UP-RERA Registration No.: <strong>{RERA_NUMBER}</strong> ·{' '}
                  <a href={UP_RERA_URL} target="_blank" rel="noopener noreferrer">Verify on up-rera.in/projects</a>
                </p>
                <p>
                  Promoter &amp; Developer: <strong>KSMB Group (K.S.M. Bashir Mohd. &amp; Sons) / Z.M. Enterprises Pvt. Ltd.</strong>
                </p>
                <p>
                  Phone / WhatsApp: <a href={PHONE_TEL}>{PHONE_DISPLAY}</a>
                </p>
              </div>
            </div>
          </div>

          <div className="footer-bottom-bar">
            <div className="footer-links">
              <a href="#privacy" onClick={(e) => { e.preventDefault(); openLegalView('privacy'); }}>Privacy Policy</a>
            </div>
            <p className="footer-copy">&copy; {new Date().getFullYear()} KSMB The Royal Retreat. All rights reserved.</p>
          </div>
        </div>
      </footer>

      {/* Desktop Right-Edge Sticky Contact Tab */}
      {view === 'home' && (
        <div className="sticky_contact">
          <button type="button" onClick={() => openModal('exampleModal', '3 BHK + Servant', 'Request Callback')}>
            Enquire Now
          </button>
        </div>
      )}

      {/* Mobile Sticky Bottom Bar */}
      <div className="mobile-sticky-cta" role="region" aria-label="Quick Contact Actions">
        <a href={WHATSAPP_HREF} target="_blank" rel="noopener noreferrer" className="sticky-cta-item sticky-cta-whatsapp">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2Zm5.81 14.01c-.24.68-1.41 1.3-1.95 1.38-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5.01-4.37-5.16-4.57-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.6-.38.8-.38h.58c.19 0 .44-.07.69.53.26.62.87 2.14.95 2.3.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.31.31-.13.62.18.3.8 1.32 1.72 2.14 1.18 1.05 2.17 1.38 2.48 1.53.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.41-.25.69-.15.28.1 1.77.84 2.08.99.3.15.51.23.58.35.08.13.08.73-.16 1.41Z" />
          </svg>
          <span>WHATSAPP</span>
        </a>
        <a href={PHONE_TEL} className="sticky-cta-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
          </svg>
          <span>CALL NOW</span>
        </a>
        <button
          type="button"
          className="sticky-cta-item sticky-cta-primary"
          onClick={() => openModal('exampleModal', '3 BHK + Servant', 'Request Callback')}
        >
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
          </svg>
          <span>ENQUIRE NOW</span>
        </button>
      </div>

      {/* Lightbox Modal */}
      {lightboxIndex !== null && (
        <div className="lightbox-modal" role="dialog" aria-modal="true">
          <div className="lightbox-backdrop" onClick={() => setLightboxIndex(null)} />
          <div className="lightbox-dialog">
            <button type="button" className="lightbox-close" aria-label="Close gallery" onClick={() => setLightboxIndex(null)}>
              &times;
            </button>
            <figure className="lightbox-figure">
              <img src={GALLERY_ITEMS[lightboxIndex].src} alt={GALLERY_ITEMS[lightboxIndex].title} />
              <button
                type="button"
                className="lightbox-nav-btn lightbox-nav-prev"
                aria-label="Previous image"
                onClick={() => setLightboxIndex((lightboxIndex - 1 + GALLERY_ITEMS.length) % GALLERY_ITEMS.length)}
              >
                &lsaquo;
              </button>
              <button
                type="button"
                className="lightbox-nav-btn lightbox-nav-next"
                aria-label="Next image"
                onClick={() => setLightboxIndex((lightboxIndex + 1) % GALLERY_ITEMS.length)}
              >
                &rsaquo;
              </button>
            </figure>
            <div className="lightbox-caption-bar">
              <div>
                <h3 className="lightbox-title">{GALLERY_ITEMS[lightboxIndex].title}</h3>
                <p className="lightbox-desc">{GALLERY_ITEMS[lightboxIndex].caption}</p>
              </div>
              <p className="lightbox-counter tabular-nums">
                {String(lightboxIndex + 1).padStart(2, '0')} / {String(GALLERY_ITEMS.length).padStart(2, '0')}
              </p>
            </div>
          </div>
        </div>
      )}

      {/* Enquiry / Brochure / Site Visit Modal */}
      {activeModal !== null && (
        <div
          className="modal-backdrop-wrap"
          role="dialog"
          aria-modal="true"
          onClick={(e) => {
            if (e.target === e.currentTarget) setActiveModal(null);
          }}
        >
          <div className="modal-card">
            <button type="button" className="modal-close-btn" aria-label="Close modal" onClick={() => setActiveModal(null)}>
              &times;
            </button>
            <div className="modal-grid">
              <div className="enquiry-popup-left">
                <h3 className="modal-title">
                  {activeModal === 'brochureModal'
                    ? 'Request E-Brochure'
                    : activeModal === 'pickupModal'
                      ? 'Book Guided Site Visit'
                      : 'KSMB The Royal Retreat'}
                </h3>
                <p className="modal-subtitle">
                  <span>
                    {activeModal === 'brochureModal'
                      ? 'Receive Brochure, Floor Plans & Costing Sheet'
                      : activeModal === 'pickupModal'
                        ? 'Experience Sample Residences & Township Greens'
                        : 'Get Priority Allotment Benefits & Floor Plans'}
                  </span>
                </p>
                <LeadForm
                  idPrefix={activeModal}
                  submitLabel={
                    activeModal === 'brochureModal'
                      ? 'Request Brochure Now'
                      : activeModal === 'pickupModal'
                        ? 'Confirm Site Visit'
                        : 'Get Instant Details'
                  }
                  compact
                  initialConfig={modalConfig}
                  initialType={modalType}
                  onSuccess={handleSuccess}
                  onOpenPrivacy={() => openLegalView('privacy')}
                />
              </div>
              <div className="enquiry-popup-right">
                <h4>We Assure</h4>
                <div className="assure-grid">
                  <div className="assure-item">
                    <img src="/assets/images/amenities/call-back.png" alt="" width={48} height={48} />
                    <p>Instant Callback</p>
                  </div>
                  <div className="assure-item">
                    <img src="/assets/images/amenities/sitevisit.png" alt="" width={48} height={48} />
                    <p>{activeModal === 'pickupModal' ? 'Priority Tour' : 'Guided Site Visit'}</p>
                  </div>
                  <div className="assure-item">
                    <img src="/assets/images/amenities/price.png" alt="" width={48} height={48} />
                    <p>Direct Price Sheet</p>
                  </div>
                </div>
                <div className="modal-direct-phone">
                  <span>Or call our Sales Desk directly</span>
                  <a href={PHONE_TEL} className="tabular-nums">{PHONE_DISPLAY}</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
