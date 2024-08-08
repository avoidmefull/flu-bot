import { FC } from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import cls from './FriendsPage.module.scss';
import { Button } from 'shared/ui/Button/Button';
import Lottie from 'lottie-react';
import happyFace from 'shared/assets/lottieJsons/happyFace.json';
import { Navbar } from 'widgets/Navbar';

interface FriendsPageProps {
    className?: string;
}

const FriendsPage: FC<FriendsPageProps> = ({ className }) => {
    return (
        <div className={classNames(cls.FriendsPage, {}, [className])}>
            <div className={cls.Content}>
                <Lottie animationData={happyFace} className={cls.AnimatedEmoji}></Lottie>
                <h1 className={cls.Title}>Invite friends. Earn points</h1>
                <h2 className={cls.Subtitle}>How it works</h2>
                <div className={cls.List}>
                    <div className={cls.ListBlock}>
                        <div className={cls.Point}></div>
                    <div className={cls.ListItem}>
                        <strong>Share your invitation link</strong>
                        <span>Get a 🍪 play pass for each frirend</span>
                    </div>
                    </div>
                    <div className={cls.ListBlock}>
                        <div className={cls.Point}></div>
                    <div className={cls.ListItem}>
                        <strong>Your friends join "name"</strong>
                        <span>And start farming points</span>
                    </div>
                    </div>
                    <div className={cls.ListBlock}>
                        <div className={cls.Point}></div>
                    <div className={cls.ListItem}>
                        <strong>Score 10% from buddies</strong>
                        <span>Plus an extra 2.5% from their referrals</span>
                    </div>
                    </div>
                    
                </div>
            </div>
            <div className={cls.ButtonContainer}>
                <Button className={cls.InviteFriendsButton}>Invite a friend</Button>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default FriendsPage;
