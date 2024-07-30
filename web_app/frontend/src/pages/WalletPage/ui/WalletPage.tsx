import { FC } from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import cls from './WalletPage.module.scss';
import { Button } from 'shared/ui/Button/Button';

interface WalletPageProps {
    className?: string;
}

export const WalletPage: FC<WalletPageProps> = ({ className }) => {
    return (
        <div className={classNames(cls.WalletPage, {}, [className])}>
            <div className={cls.Content}>
                
            </div>
            <div className={cls.ButtonContainer}>
            <img src='https://cdn-0.emojis.wiki/emoji-pics-lf/telegram/dove-telegram.gif' alt="Flying Twitter Bird" className={cls.AnimatedEmoji} />
                <Button className={cls.ConnectWalletButton}>Connect wallet</Button>
            </div>
            <div className={cls.NavbarPlaceholder}></div>
        </div>
    );
};

export default WalletPage;