import React from 'react';

interface BrandIconProps {
  size?: number | 'xs' | 'sm' | 'md' | 'lg' | 'xl';
  variant?: 'default' | 'white' | 'monochrome' | 'emerald';
  className?: string;
}

export const BrandIcon: React.FC<BrandIconProps> = ({
  size = 'md',
  variant = 'default',
  className = '',
}) => {
  const pixelSize = typeof size === 'number'
    ? size
    : {
        xs: 24,
        sm: 32,
        md: 40,
        lg: 48,
        xl: 56,
      }[size] || 40;

  const bgFill =
    variant === 'white'
      ? '#187A63'
      : variant === 'monochrome'
      ? '#172B43'
      : variant === 'emerald'
      ? '#187A63'
      : '#142B4A';

  const pillarFill = '#FFFFFF';
  const loopStroke =
    variant === 'monochrome'
      ? '#FFFFFF'
      : variant === 'white'
      ? '#FFFFFF'
      : '#187A63';

  const checkStroke =
    variant === 'monochrome'
      ? '#FFFFFF'
      : '#2ED3B7';

  return (
    <svg
      width={pixelSize}
      height={pixelSize}
      viewBox="0 0 64 64"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={`shrink-0 ${className}`}
      aria-label="InternProven Icon"
    >
      <rect width="64" height="64" rx="16" fill={bgFill} />
      {/* "I" Pillar */}
      <rect x="14" y="16" width="9" height="32" rx="4.5" fill={pillarFill} />
      {/* "P" Loop */}
      <path
        d="M23 20.5H35.5C41.299 20.5 46 25.201 46 31C46 36.799 41.299 41.5 35.5 41.5H23"
        stroke={loopStroke}
        strokeWidth="7"
        strokeLinecap="round"
      />
      {/* Verified Check Accent */}
      <path
        d="M30 31L35 36L44 26"
        stroke={checkStroke}
        strokeWidth="3.5"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
    </svg>
  );
};

export default BrandIcon;
