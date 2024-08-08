import React from 'react';
import cls from './Bird.module.scss';

const Bird: React.FC<{ position: number }> = ({ position }) => {
  return <div className={cls.bird} style={{ top: `${position}%` }} />;
};

export default Bird;
