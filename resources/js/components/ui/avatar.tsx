import React from 'react';

export interface AvatarProps {
  initials: string;
  name?: string;
  size?: 'sm' | 'md' | 'lg';
  className?: string;
}

export const Avatar: React.FC<AvatarProps> = ({
  initials,
  name,
  size = 'md',
  className = '',
}) => {
  const sizeStyles = {
    sm: 'w-7 h-7 text-[10px]',
    md: 'w-9 h-9 text-label-sm',
    lg: 'w-12 h-12 text-label-lg font-bold',
  };

  return (
    <div
      title={name}
      className={`rounded-full bg-secondary text-on-secondary flex items-center justify-center font-medium shrink-0 ${sizeStyles[size]} ${className}`}
    >
      {initials}
    </div>
  );
};
