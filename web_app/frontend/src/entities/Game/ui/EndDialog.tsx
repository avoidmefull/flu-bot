import React from 'react';
import styles from './EndDialog.module.scss';
import CurrencyIcon from 'shared/assets/icons/currencyIcon.svg';
import Lottie from 'lottie-react';
import flyingMoney from 'shared/assets/lottieJsons/flyingMoney.json'; 

interface EndDialogProps {
  showDialog: boolean;
  score: number;
  bestScore: number;
}

const EndDialog: React.FC<EndDialogProps> = ({ showDialog, score, bestScore }) => {
  if (!showDialog) return null;

  return (
    <div className={styles.endDialog}>
      <div className={styles.dialogContent}>
        <Lottie animationData={flyingMoney} className={styles.AnimatedEmoji} />   
        <h2>Congratulations!</h2>
        <p>Wanna try again?</p>
        <div className={styles.scoreContainer}>
          <CurrencyIcon className={styles.currencyIcon} />
          <span>{score * 10}</span>
        </div>
        <p>Rewards</p>
        <div className={styles.buttonContainer}>
          <button className={styles.shareButton}>Share you win</button>
          <button onClick={() => window.location.reload()} className={styles.playAgainButton}>
            Play <span className={styles.ticketCount}>(🍪34 left)</span>
          </button>
        </div>
      </div>
    </div>
  );
};

export default EndDialog;
