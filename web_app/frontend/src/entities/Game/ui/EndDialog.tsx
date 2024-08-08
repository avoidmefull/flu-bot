import React from 'react';

interface EndDialogProps {
  showDialog: boolean;
  score: number;
  bestScore: number;
}

const EndDialog: React.FC<EndDialogProps> = ({ showDialog, score, bestScore }) => {
  if (!showDialog) return null;

  return (
    <div className="end-dialog">
      <h2>Game Over</h2>
      <p>Score: {score}</p>
      <p>Best Score: {bestScore}</p>
      <button onClick={() => window.location.reload()}>Play Again</button>
    </div>
  );
};

export default EndDialog;
