import React from 'react';
import { Link } from '@inertiajs/react';
import { BrandIcon } from './BrandIcon';

export interface BrandLogoProps {
  variant?: 'horizontal' | 'icon' | 'white' | 'monochrome';
  size?: 'sm' | 'md' | 'lg' | 'xl';
  showTagline?: boolean;
  taglineText?: string;
  adminBadge?: boolean;
  href?: string;
  className?: string;
}

export const BrandLogo: React.FC<BrandLogoProps> = ({
  variant = 'horizontal',
  size = 'md',
  showTagline = true,
  taglineText = 'Real Experience. Verified Skills.',
  adminBadge = false,
  href,
  className = '',
}) => {
  if (variant === 'icon') {
    const iconContent = (
      <BrandIcon
        size={size}
        variant="default"
        className={className}
      />
    );
    if (href) {
      return <Link href={href} className="inline-flex">{iconContent}</Link>;
    }
    return iconContent;
  }

  const iconSizes = {
    sm: 32,
    md: 40,
    lg: 48,
    xl: 56,
  };

  const titleSizes = {
    sm: 'text-lg',
    md: 'text-xl',
    lg: 'text-2xl',
    xl: 'text-3xl',
  };

  const subSizes = {
    sm: 'text-[9px] tracking-wider',
    md: 'text-[10px] tracking-wider',
    lg: 'text-xs tracking-widest',
    xl: 'text-xs tracking-widest',
  };

  const isWhite = variant === 'white';
  const isMono = variant === 'monochrome';

  const textPrimaryColor = isWhite
    ? 'text-white'
    : isMono
    ? 'text-[#172B43]'
    : 'text-[#142B4A]';

  const textAccentColor = isWhite
    ? 'text-[#2ED3B7]'
    : isMono
    ? 'text-[#172B43]'
    : 'text-[#187A63]';

  const subTextColor = isWhite
    ? 'text-slate-300'
    : isMono
    ? 'text-slate-500'
    : 'text-slate-500';

  const content = (
    <div className={`flex items-center gap-3 select-none ${className}`}>
      <BrandIcon
        size={iconSizes[size]}
        variant={isWhite ? 'white' : isMono ? 'monochrome' : 'default'}
      />
      <div className="flex flex-col">
        <div className="flex items-center gap-1.5">
          <span
            className={`font-bold ${titleSizes[size]} leading-none tracking-tight ${textPrimaryColor}`}
          >
            Intern<span className={`font-extrabold ${textAccentColor}`}>Proven</span>
          </span>
          {adminBadge && (
            <span className="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200 uppercase tracking-wide">
              Admin
            </span>
          )}
        </div>
        {showTagline && (
          <span
            className={`font-semibold ${subSizes[size]} uppercase -mt-0.5 mt-1 ${subTextColor}`}
          >
            {taglineText}
          </span>
        )}
      </div>
    </div>
  );

  if (href) {
    return (
      <Link href={href} className="inline-flex items-center focus:outline-none">
        {content}
      </Link>
    );
  }

  return content;
};

export default BrandLogo;
