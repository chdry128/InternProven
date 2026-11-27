import React from 'react';

export interface BrandIconProps {
  size?: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | number;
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

  const src = variant === 'white'
    ? '/images/branding/brand-mark-white.png'
    : '/images/branding/brand-mark.png';

  const filterClass = variant === 'monochrome' ? 'grayscale contrast-125' : '';

  return (
    <img
      src={src}
      alt="InternProven"
      width={pixelSize}
      height={pixelSize}
      style={{ width: pixelSize, height: pixelSize }}
      className={`inline-block shrink-0 object-contain select-none ${filterClass} ${className}`.trim()}
      draggable={false}
    />
  );
};

export default BrandIcon;
