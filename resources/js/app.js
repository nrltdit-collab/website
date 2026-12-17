import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import {
  createIcons,
  ArrowDown,
  ArrowLeft,
  ArrowRight,
  ArrowUp,
  ArrowUpRight,
  Award,
  Banknote,
  BookOpen,
  Briefcase,
  Building2,
  Check,
  CheckCircle2,
  ChevronDown,
  ChevronRight,
  ClipboardCheck,
  Clock,
  Compass,
  ExternalLink,
  Facebook,
  FileText,
  Headphones,
  HelpCircle,
  Hourglass,
  House,
  Inbox,
  Info,
  Instagram,
  KeyRound,
  LayoutDashboard,
  Linkedin,
  Lock,
  LogOut,
  Mail,
  MailCheck,
  Menu,
  MessageCircle,
  MessageSquare,
  Moon,
  Newspaper,
  Pencil,
  Phone,
  Plus,
  PlusCircle,
  RefreshCw,
  Save,
  Search,
  Send,
  Settings,
  ShieldAlert,
  ShieldCheck,
  Star,
  Store,
  Sun,
  Trash2,
  TriangleAlert,
  Twitter,
  User,
  Wrench,
  X,
  Zap,
} from 'lucide';
import './frontend.js';
import './theme-toggle.js';

gsap.registerPlugin(ScrollTrigger);
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

// The Blade templates reference a fixed set of icons plus icon names that site
// editors pick in the dashboard. Shipping only the icons the templates use
// keeps the main bundle small (the full library has ~1,700 icons); if a page
// references an icon outside this set, the full library is loaded lazily and
// the icons are rendered from it.
const coreIcons = {
  ArrowDown,
  ArrowLeft,
  ArrowRight,
  ArrowUp,
  ArrowUpRight,
  Award,
  Banknote,
  BookOpen,
  Briefcase,
  Building2,
  Check,
  CheckCircle2,
  ChevronDown,
  ChevronRight,
  ClipboardCheck,
  Clock,
  Compass,
  ExternalLink,
  Facebook,
  FileText,
  Headphones,
  HelpCircle,
  Hourglass,
  House,
  Inbox,
  Info,
  Instagram,
  KeyRound,
  LayoutDashboard,
  Linkedin,
  Lock,
  LogOut,
  Mail,
  MailCheck,
  Menu,
  MessageCircle,
  MessageSquare,
  Moon,
  Newspaper,
  Pencil,
  Phone,
  Plus,
  PlusCircle,
  RefreshCw,
  Save,
  Search,
  Send,
  Settings,
  ShieldAlert,
  ShieldCheck,
  Star,
  Store,
  Sun,
  Trash2,
  TriangleAlert,
  Twitter,
  User,
  Wrench,
  X,
  Zap,
};

function toPascalCase(name) {
  return name
    .split('-')
    .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
    .join('');
}

function renderIcons() {
  const hasUnknownIcon = [...document.querySelectorAll('[data-lucide]')].some((el) => {
    const name = el.getAttribute('data-lucide');
    return name && !coreIcons[toPascalCase(name)];
  });

  if (!hasUnknownIcon) {
    createIcons({ icons: coreIcons });
    return;
  }

  import('./lucide-all.js')
    .then(({ icons }) => {
      window.lucide = { createIcons: () => createIcons({ icons }) };
      createIcons({ icons });
    })
    .catch(() => {
      // Icon rendering is cosmetic; never break the page over it.
    });
}

window.lucide = { createIcons: renderIcons };
Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();
