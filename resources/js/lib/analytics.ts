declare global {
  interface Window {
    dataLayer?: any[];
    plausible?: (eventName: string, options?: { props?: Record<string, any> }) => void;
    gtag?: (...args: any[]) => void;
  }
}

export type AnalyticsEvent =
  | 'signup'
  | 'enroll'
  | 'task_submit'
  | 'certificate_issued'
  | 'passport_enabled'
  | 'resume_created'
  | 'resume_downloaded'
  | 'skill_card_downloaded';

/**
 * Universal privacy-friendly analytics event dispatcher.
 * Dispatches to Plausible and GA4 if available.
 * Operates as a silent no-op in development or if analytics is blocked.
 */
export function trackEvent(event: AnalyticsEvent, props?: Record<string, any>): void {
  try {
    if (typeof window !== 'undefined') {
      if (typeof window.plausible === 'function') {
        window.plausible(event, props ? { props } : undefined);
      }
      if (typeof window.gtag === 'function') {
        window.gtag('event', event, props || {});
      }
    }
  } catch (err) {
    // Non-blocking error handling for privacy extensions or dev mode
  }
}

/**
 * Dispatch an SPA navigation page view to Google Analytics / Google Tag.
 */
export function trackPageView(url?: string): void {
  try {
    if (typeof window === 'undefined') return;
    const pagePath = url || `${window.location.pathname}${window.location.search}`;
    window.setTimeout(() => {
      if (typeof window.gtag === 'function') {
        window.gtag('event', 'page_view', {
          page_path: pagePath,
          page_location: window.location.href,
          page_title: document.title,
        });
      }
    }, 60);
  } catch {
    // Non-blocking error handling for privacy extensions or dev mode
  }
}

