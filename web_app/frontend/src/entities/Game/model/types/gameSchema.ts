export interface Bird {
    position: number;
  }
  
  export interface Game {
    status: 'ready' | 'playing' | 'over';
  }
  
  export interface Obstacle {
    position: number;
    height: number;
  }
  
  export interface GameSchema {
    bird: Bird;
    status: 'ready' | 'playing' | 'over';
    obstacles: Obstacle[];
  }
  
  export interface Circle {
    x: number;
    y: number;
    radius: number;
  }
  
  export interface Rectangle {
    x: number;
    y: number;
    width: number;
    height: number;
  }