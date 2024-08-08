import React from 'react';
import cls from './Obstacles.module.scss';

interface ObstacleProps {
  obstacles: { position: number; height: number }[];
}

const Obstacles: React.FC<ObstacleProps> = ({ obstacles }) => {
  return (
    <div className={cls.obstacles}>
      {obstacles.map((obs, index) => (
        <div key={index} className={cls.obstacle} style={{ left: `${obs.position}%`, height: `${obs.height}%` }} />
      ))}
    </div>
  );
};

export default Obstacles;