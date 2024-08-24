import { FC } from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import { BirdsBackground } from 'widgets/BirdsBackground';
import cls from './HomePage.module.scss';
import { Button, ThemeButton } from 'shared/ui/Button/Button';
import ProfilePicture from 'shared/assets/imgs/testAvatar.jpg';
import gameBackground from 'shared/assets/imgs/gameBackground.png';
import Bird from 'shared/assets/imgs/bird.png';
import CurrencyIcon from 'shared/assets/icons/currencyIcon.svg';
import { Navbar } from 'widgets/Navbar';
import { useNavigate } from 'react-router-dom'; 

interface HomePageProps {
    className?: string;
}

export const HomePage: FC<HomePageProps> = ({ className }) => {
    const navigate = useNavigate(); 

    const handlePlayClick = () => {
        navigate('/game'); 
    };

    

    return (
        <div className={classNames(cls.HomePage, {}, [className])}>
            <div className={cls.Content}>
                <BirdsBackground className={cls.BirdsBackground} />
                <div className={cls.ProfileSection}>
                    <img src={ProfilePicture} alt="Profile" className={cls.ProfilePicture} />
                    <h2 className={cls.Username}>freddieka</h2>
                    <h1 className={cls.Balance}><CurrencyIcon className={cls.BalanceIcon} /> 1,370</h1>
                </div>
                <div className={cls.GameSection}>
                    <div className={cls.GameCard}>
                        <img src={gameBackground} alt="Game Background" className={cls.GameBackground} />
                        <div className={cls.GameInfo}>
                            <img src={Bird} alt="Game Icon" className={cls.GameIcon} />
                            <h3 className={cls.GameTitle}>Flappy game</h3>
                            <p className={cls.GamePoints}>🍪35</p>
                        </div>
                        <Button className={cls.PlayButton} theme={ThemeButton.TASK} onClick={handlePlayClick}>Play</Button>
                    </div>
                </div>
            </div>
            <div className={cls.ButtonContainer}>
                <Button className={cls.StartFarming}>Start farming</Button>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default HomePage;