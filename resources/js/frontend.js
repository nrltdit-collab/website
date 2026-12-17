function trustBridgeApp() {
      return {
        // Base path for relative links ('' on root pages, '../' in subfolders)
        basePath: window.TBF_BASE || '',

        // Navigation State
        mobileMenu: false,
        mobileSub: null,
        activeMega: null,
        closeTimer: null,
        activeFaq: 0,
        toast: { show: false, title: '', message: '' },

        // 60-Second Auto-Advancing Multi-Step Form State
        formState: {
          step: 1,
          isAdvancing: false,
          isProcessing: false,
          isCompleted: false
        },
        formData: {
          amount: '',
          purpose: '',
          timeInBusiness: '',
          monthlyRevenue: '',
          creditScore: '',
          entityType: '',
          industry: '',
          businessName: '',
          fullName: '',
          email: '',
          phone: ''
        },

        // Option Cards for Steps 1–7
        stepOptions: {
          amounts: [
            { value: '$10k – $25k', label: '$10k – $25k', sub: 'Fast working capital' },
            { value: '$25k – $50k', label: '$25k – $50k', sub: 'Inventory & growth' },
            { value: '$50k – $150k', label: '$50k – $150k', sub: 'Expansion & equipment' },
            { value: '$150k – $600k+', label: '$150k – $600k+', sub: 'Institutional scale' }
          ],
          purposes: [
            { value: 'Working Capital & Cash Flow', label: 'Working Capital & Cash Flow', icon: 'briefcase' },
            { value: 'Equipment Purchase', label: 'Equipment Purchase', icon: 'truck' },
            { value: 'Inventory & Supplies', label: 'Inventory & Supplies', icon: 'package' },
            { value: 'Expansion & Marketing', label: 'Expansion & Marketing', icon: 'trending-up' },
            { value: 'Debt Refinancing', label: 'Debt Refinancing', icon: 'refresh-cw' }
          ],
          timeInBusiness: [
            { value: 'Less than 6 months', label: 'Less than 6 months', sub: 'Early-stage & startup options' },
            { value: '6 – 12 months', label: '6 – 12 months', sub: 'Meets standard baseline' },
            { value: '1 – 2 years', label: '1 – 2 years', sub: 'Expanded funding capacity' },
            { value: '2 – 5 years', label: '2 – 5 years', sub: 'Preferred underwriting tier' },
            { value: '5+ years', label: '5+ years', sub: 'Prime institutional programs' }
          ],
          monthlyRevenue: [
            { value: 'Under $15,000', label: 'Under $15,000 / mo', sub: 'Partner network matching' },
            { value: '$15,000 – $25,000', label: '$15,000 – $25,000 / mo', sub: 'Standard qualification tier' },
            { value: '$25,000 – $50,000', label: '$25,000 – $50,000 / mo', sub: 'Strong cash-flow tier' },
            { value: '$50,000 – $100,000', label: '$50,000 – $100,000 / mo', sub: 'High-capacity funding tier' },
            { value: '$100,000+', label: '$100,000+ / mo', sub: 'Prime institutional tier' }
          ],
          creditScore: [
            { value: 'Excellent (720+)', label: 'Excellent (720+)', sub: 'Top-tier program access' },
            { value: 'Good (680–719)', label: 'Good (680–719)', sub: 'Strong approval profile' },
            { value: 'Fair (620–679)', label: 'Fair (620–679)', sub: 'Cash-flow focused review' },
            { value: 'Below 620', label: 'Below 620 (500+)', sub: 'Revenue-backed eligibility' }
          ],
          entityType: [
            { value: 'LLC', label: 'LLC', sub: 'Limited Liability Company' },
            { value: 'Corporation', label: 'Corporation', sub: 'S-Corp or C-Corp' },
            { value: 'Sole Proprietorship', label: 'Sole Proprietorship', sub: 'Individual business owner' },
            { value: 'Partnership', label: 'Partnership', sub: 'LLP / General Partnership' }
          ],
          industry: [
            { value: 'Retail & E-Commerce', label: 'Retail & E-Commerce', icon: 'shopping-bag' },
            { value: 'Construction & Trades', label: 'Construction & Trades', icon: 'hard-hat' },
            { value: 'Restaurant & Hospitality', label: 'Restaurant & Hospitality', icon: 'utensils' },
            { value: 'Healthcare & Medical', label: 'Healthcare & Medical', icon: 'heart-pulse' },
            { value: 'Trucking & Logistics', label: 'Trucking & Logistics', icon: 'truck' },
            { value: 'Professional Services / Other', label: 'Professional / Other', icon: 'briefcase' }
          ]
        },

        // Borrowing Capacity Estimator State
        estimator: {
          monthlyRev: 65000,
          timeInBiz: 18,
          useOfFunds: 'Expansion'
        },

        // Funding Programs Catalog (Strictly "Funding Options")
        fundingPrograms: [
      {
            "slug": "working-capital-loan",
            "name": "Working Capital Loan",
            "badge": "Direct Capital",
            "icon": "briefcase",
            "shortNote": "Fast lump-sum capital up to $600K",
            "description": "Fast lump-sum financing designed to stabilize cash flow, purchase bulk inventory, launch marketing, or cover immediate operational opportunities.",
            "bullets": [
                  "Funding from $5,000 to $600,000",
                  "Daily, weekly, or monthly schedules",
                  "Approvals in as little as 2 hours"
            ]
      },
      {
            "slug": "merchant-cash-advance",
            "name": "Merchant Cash Advance",
            "badge": "Direct Capital",
            "icon": "trending-up",
            "shortNote": "Flexible revenue-aligned remittances",
            "description": "Ideal for seasonal businesses or fluctuating card sales. Remittances flex naturally with your daily revenue so slower weeks never strain liquidity.",
            "bullets": [
                  "Evaluated on gross sales, not just FICO",
                  "No hard collateral requirements",
                  "Same-day wire funding available"
            ]
      },
      {
            "slug": "business-line-of-credit",
            "name": "Business Line of Credit",
            "badge": "Revolving Credit",
            "icon": "layers",
            "shortNote": "Revolving facility up to $300K",
            "description": "Qualify once for a revolving credit facility up to $300,000. Draw capital whenever an expense arises and pay only on the funds you utilize.",
            "bullets": [
                  "Credit lines up to $300,000",
                  "Replenishes automatically as you repay",
                  "On-demand ACH draws"
            ]
      },
      {
            "slug": "equipment-financing",
            "name": "Equipment Financing",
            "badge": "Asset-Backed",
            "icon": "truck",
            "shortNote": "Machinery, fleet & commercial gear",
            "description": "Purchase or upgrade commercial machinery, vehicles, medical systems, or restaurant equipment without draining your operating cash reserves.",
            "bullets": [
                  "Equipment acts as built-in collateral",
                  "New and used commercial gear eligible",
                  "Preserves existing bank credit lines"
            ]
      },
      {
            "slug": "long-term-business-loans",
            "name": "Long-Term Business Loans",
            "badge": "Growth Capital",
            "icon": "landmark",
            "shortNote": "Multi-year expansion financing",
            "description": "Built for established businesses with strong operating histories seeking multi-year capital for location build-outs, acquisitions, or major expansion.",
            "bullets": [
                  "Predictable fixed monthly schedules",
                  "Larger capital allocations available",
                  "Dedicated underwriting advisor"
            ]
      },
      {
            "slug": "sba-loans",
            "name": "SBA Loan Programs",
            "badge": "Partner Network",
            "icon": "shield-check",
            "shortNote": "Partner-backed long-horizon loans",
            "description": "Streamlined access to SBA-backed financing through our institutional lending partners, helping qualified owners secure long-horizon capital.",
            "bullets": [
                  "Guided packaging & document prep",
                  "Commercial real estate & expansion use",
                  "Extended repayment horizons"
            ]
      }
],

        industries: [
      {
            "slug": "restaurants",
            "name": "Restaurants",
            "icon": "utensils",
            "summary": "Kitchen upgrades, seasonal staffing, and multi-location build-outs."
      },
      {
            "slug": "construction",
            "name": "Construction",
            "icon": "hard-hat",
            "summary": "Bridge mobilization costs and material purchases ahead of draw payouts."
      },
      {
            "slug": "healthcare",
            "name": "Healthcare",
            "icon": "heart-pulse",
            "summary": "Diagnostic equipment, clinic expansion, and insurance cycle bridging."
      },
      {
            "slug": "retail",
            "name": "Retail & E-Com",
            "icon": "shopping-bag",
            "summary": "Peak-season inventory stocking and omnichannel storefront growth."
      },
      {
            "slug": "transportation",
            "name": "Transportation",
            "icon": "truck",
            "summary": "Fleet additions, commercial repairs, fuel reserves, and freight ops."
      },
      {
            "slug": "consulting",
            "name": "Consulting & B2B",
            "icon": "briefcase",
            "summary": "Payroll scaling and enterprise contract fulfillment without equity dilution."
      },
      {
            "slug": "landscaping",
            "name": "Landscaping",
            "icon": "trees",
            "summary": "Commercial mowers, crew expansion, and spring-to-fall cash flow."
      },
      {
            "slug": "auto-gas",
            "name": "Auto & Gas",
            "icon": "fuel",
            "summary": "Bay lifts, POS upgrades, fuel inventory, and convenience store expansion."
      }
],

        // Page-specific FAQs (injected via window.TBF_FAQS) or site defaults
        faqs: window.TBF_FAQS || [
          {
            q: 'Will checking my eligibility in the 60-second form affect my credit score?',
            a: 'No. Submitting your initial pre-qualification request uses a soft credit inquiry only, which has zero impact on your personal or business FICO® score.'
          },
          {
            q: 'How are my financing terms and pricing determined?',
            a: 'Rather than quoting generic placeholder numbers upfront, our underwriting team evaluates your actual monthly deposit consistency, time in business, industry profile, and requested capital amount. You receive customized, transparent written offers to review with no obligation to accept.'
          },
          {
            q: 'What are the minimum requirements to qualify?',
            a: 'Most programs require at least 6 months of active U.S. business operations, $15,000 or more in average monthly gross deposits into a business bank account, and a personal credit score starting around 500+.'
          },
          {
            q: 'How quickly can funds be deposited once approved?',
            a: 'Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours.'
          }
        ],

        // Contact Form State (contact.html)
        contact: { name: '', email: '', phone: '', message: '' },
        contactSent: false,
        contactSubmitting: false,

        // Computed Properties
        get secondsRemaining() {
          const map = { 1: 60, 2: 50, 3: 42, 4: 34, 5: 26, 6: 18, 7: 12, 8: 8 };
          return map[this.formState.step] || 10;
        },

        get prequalSummary() {
          const rev = this.formData.monthlyRevenue;
          let estimatedRange = '$25,000 – $125,000';
          if (rev === '$100,000+') estimatedRange = '$100,000 – $600,000';
          else if (rev === '$50,000 – $100,000') estimatedRange = '$50,000 – $250,000';
          else if (rev === '$25,000 – $50,000') estimatedRange = '$25,000 – $110,000';
          else if (rev === '$15,000 – $25,000') estimatedRange = '$10,000 – $45,000';
          else estimatedRange = '$5,000 – $25,000 (Partner Network)';

          const purposeMap = {
            'Equipment Purchase': 'Equipment Financing / Term Facility',
            'Working Capital & Cash Flow': 'Working Capital Loan / Line of Credit',
            'Inventory & Supplies': 'Working Capital / Merchant Cash Advance',
            'Expansion & Marketing': 'Working Capital / Long-Term Business Loan',
            'Debt Refinancing': 'Consolidation & Working Capital Program'
          };

          return {
            estimatedRange,
            recommendedProgram: purposeMap[this.formData.purpose] || 'Working Capital Loan'
          };
        },

        get estimatorMinCap() {
          return Math.round((this.estimator.monthlyRev * 0.75) / 1000) * 1000;
        },

        get estimatorMaxCap() {
          const mult = this.estimator.timeInBiz >= 24 ? 1.65 : (this.estimator.timeInBiz >= 12 ? 1.35 : 1.05);
          return Math.min(600000, Math.round((this.estimator.monthlyRev * mult) / 5000) * 5000);
        },

        get estimatorDocsNeeded() {
          return this.estimatorMaxCap > 150000
            ? 'Last 4 months business bank statements + YTD P&L'
            : 'Last 3 months business bank statements + Driver License';
        },

        // Navigation Hover Bridge Methods
        openMenu(name) {
          if (this.closeTimer) {
            clearTimeout(this.closeTimer);
            this.closeTimer = null;
          }
          this.activeMega = name;
          this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },

        scheduleClose() {
          this.closeTimer = setTimeout(() => {
            this.activeMega = null;
          }, 180);
        },

        toggleMenu(name) {
          this.activeMega = this.activeMega === name ? null : name;
          this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
        },

        // 60-Second Form Auto-Advance Logic (250ms visual confirmation delay)
        selectAndAdvance(field, value) {
          if (this.formState.isAdvancing) return;
          this.formData[field] = value;
          this.formState.isAdvancing = true;

          setTimeout(() => {
            if (this.formState.step < 8) {
              this.formState.step++;
            }
            this.formState.isAdvancing = false;
            this.$nextTick(() => {
              if (window.lucide) window.lucide.createIcons();
            });
          }, 250);
        },

        prevStep() {
          if (this.formState.step > 1 && !this.formState.isAdvancing) {
            this.formState.step--;
            this.$nextTick(() => {
              if (window.lucide) window.lucide.createIcons();
            });
          }
        },

        formatPhone() {
          const digits = this.formData.phone.replace(/\D/g, '').slice(0, 10);
          if (digits.length >= 7) {
            this.formData.phone = `(${digits.slice(0, 3)}) ${digits.slice(3, 6)}-${digits.slice(6)}`;
          } else if (digits.length >= 4) {
            this.formData.phone = `(${digits.slice(0, 3)}) ${digits.slice(3)}`;
          } else if (digits.length > 0) {
            this.formData.phone = `(${digits}`;
          }
        },

        csrfHeaders() {
          const raw = document.cookie.split('; ').find(c => c.startsWith('XSRF-TOKEN='))?.slice('XSRF-TOKEN='.length) || '';
          if (raw) {
            try {
              return { 'X-XSRF-TOKEN': decodeURIComponent(raw) };
            } catch (e) {
              return { 'X-XSRF-TOKEN': raw };
            }
          }
          return { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' };
        },

        extractSecurityFields(formEl) {
          const extra = {};
          if (!formEl) return extra;
          const fd = new FormData(formEl);
          for (const [key, value] of fd.entries()) {
            if (key === '_token') continue;
            extra[key] = value;
          }
          return extra;
        },

        async submitFinalForm(formEl) {
          if (this.formState.isProcessing) return;
          this.formState.isProcessing = true;

          const summary = this.prequalSummary;
          const securityFields = this.extractSecurityFields(formEl);

          try {
            const response = await fetch('/prequal-submit', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...this.csrfHeaders()
              },
              body: JSON.stringify({
                ...securityFields,
                amount: this.formData.amount,
                purpose: this.formData.purpose,
                time_in_business: this.formData.timeInBusiness,
                monthly_revenue: this.formData.monthlyRevenue,
                credit_score: this.formData.creditScore,
                entity_type: this.formData.entityType,
                industry: this.formData.industry,
                business_name: this.formData.businessName,
                full_name: this.formData.fullName,
                email: this.formData.email,
                phone: this.formData.phone,
                estimated_range: summary.estimatedRange,
                recommended_program: summary.recommendedProgram,
                source_url: window.location.href
              })
            });

            if (!response.ok) {
              const errData = await response.json().catch(() => ({}));
              const firstError = errData?.errors ? Object.values(errData.errors).flat()[0] : null;
              throw new Error(firstError || errData.message || 'Unable to submit your request. Please check your entries.');
            }

            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
              throw new Error('Submission could not be verified. Please refresh the page and try again.');
            }

            this.formState.isProcessing = false;
            this.formState.isCompleted = true;
            this.notify(
              'Pre-Qualification Profile Submitted',
              'Custom offers are being prepared for ' + this.formData.businessName + '. Zero impact to your FICO® score.'
            );
            this.$nextTick(() => {
              if (window.lucide) window.lucide.createIcons();
            });
          } catch (error) {
            this.formState.isProcessing = false;
            if (window.turnstile) window.turnstile.reset();
            this.notify(
              'Submission Error',
              error.message || 'Please check your information and try again.'
            );
          }
        },

        resetForm() {
          this.formState.isCompleted = false;
          this.formState.isProcessing = false;
          this.formState.step = 1;
          if (window.turnstile) window.turnstile.reset();
          this.$nextTick(() => {
            if (window.lucide) window.lucide.createIcons();
          });
        },

        async submitContact(formEl) {
          if (this.contactSubmitting) return;
          this.contactSubmitting = true;

          const securityFields = this.extractSecurityFields(formEl);

          try {
            const response = await fetch('/contact-submit', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...this.csrfHeaders()
              },
              body: JSON.stringify({
                ...securityFields,
                name: this.contact.name,
                phone: this.contact.phone,
                email: this.contact.email,
                message: this.contact.message,
                source_url: window.location.href
              })
            });

            if (!response.ok) {
              const errData = await response.json().catch(() => ({}));
              const firstError = errData?.errors ? Object.values(errData.errors).flat()[0] : null;
              throw new Error(firstError || errData.message || 'Unable to send message. Please check your entries.');
            }

            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
              throw new Error('Submission could not be verified. Please refresh the page and try again.');
            }

            this.contactSent = true;
            this.notify(
              'Message Sent',
              'A senior funding advisor will reach out within one business hour.'
            );
            this.$nextTick(() => {
              if (window.lucide) window.lucide.createIcons();
            });
          } catch (error) {
            if (window.turnstile) window.turnstile.reset();
            this.notify(
              'Submission Error',
              error.message || 'Please check your information and try again.'
            );
          } finally {
            this.contactSubmitting = false;
          }
        },

        resetContact() {
          this.contactSent = false;
          this.contact = { name: '', email: '', phone: '', message: '' };
        },

        scrollToForm() {
          const el = document.getElementById('prequal-form') || document.getElementById('contact-form');
          if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
          } else {
            const offersUrl = (window.TBF_ROUTE_MAP && window.TBF_ROUTE_MAP.offers) ? window.TBF_ROUTE_MAP.offers : '/offers';
            window.location.href = offersUrl + '#prequal-form';
          }
        },

        selectProgramAndScroll(programName) {
          this.activeMega = null;
          const purposeMap = {
            'Working Capital Loan': 'Working Capital & Cash Flow',
            'Merchant Cash Advance': 'Working Capital & Cash Flow',
            'Business Line of Credit': 'Working Capital & Cash Flow',
            'Equipment Financing': 'Equipment Purchase',
            'Long-Term Business Loans': 'Expansion & Marketing',
            'SBA Loan Programs': 'Expansion & Marketing'
          };
          this.formData.purpose = purposeMap[programName] || 'Working Capital & Cash Flow';
          this.formState.isCompleted = false;
          this.formState.step = 1;
          this.scrollToForm();
          this.notify(programName + ' Selected', 'Complete the 60-second check to review tailored offers.');
        },

        notify(title, message) {
          this.toast.title = title;
          this.toast.message = message;
          this.toast.show = true;
          this.$nextTick(() => {
            if (window.lucide) window.lucide.createIcons();
          });
          setTimeout(() => {
            this.toast.show = false;
          }, 4800);
        }
      };
    }

    // Initialize Lucide Icons & Subtle GSAP Animations
    document.addEventListener('alpine:initialized', () => {
      if (window.lucide) {
        window.lucide.createIcons();
      }
    });

    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) {
        window.lucide.createIcons();
      }
      if (window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
        gsap.from('.hero-animate', {
          y: 22,
          opacity: 0,
          duration: 0.75,
          stagger: 0.12,
          ease: 'power3.out',
          clearProps: 'all'
        });
        gsap.utils.toArray('.reveal-up').forEach((el) => {
          gsap.from(el, {
            scrollTrigger: {
              trigger: el,
              start: 'top 88%',
              once: true
            },
            y: 20,
            opacity: 0,
            duration: 0.65,
            ease: 'power2.out',
            clearProps: 'all'
          });
        });
      }
    });
window.trustBridgeApp = trustBridgeApp;
