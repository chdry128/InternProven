import React from 'react';

export interface CardProps extends React.HTMLAttributes<HTMLDivElement> {
  variant?: 'default' | 'muted' | 'hero-navy';
  children: React.ReactNode;
}

export const Card: React.FC<CardProps> = ({
  variant = 'default',
  className = '',
  children,
  ...props
}) => {
  const variantStyles = {
    default: 'bg-surface-container-lowest border border-outline-variant/30 text-on-surface shadow-sm',
    muted: 'bg-surface-container-low border border-outline-variant/20 text-on-surface',
    'hero-navy': 'bg-inverse-surface text-inverse-on-surface shadow-md',
  };

  return (
    <div
      className={`rounded-xl transition-all duration-200 ${variantStyles[variant]} ${className}`}
      {...props}
    >
      {children}
    </div>
  );
};
