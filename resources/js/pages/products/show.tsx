import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowRight,
    BadgeCheck,
    ChartColumn,
    Clock,
    Code,
    FileText,
    Image as ImageIcon,
    KeyRound,
    Layers,
    Mail,
    MailX,
    MessageSquareOff,
    Paperclip,
    Phone,
    PhoneCall,
    ReceiptText,
    ShieldCheck,
    Users,
    Wallet,
    Webhook,
    Workflow,
    type LucideIcon,
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { dashboard, home, pricing } from '@/routes';
import { create as clientSignup } from '@/routes/client-registration';
import {
    bulkSms,
    emailMarketing,
    features,
    smsApi,
    voiceBroadcast,
} from '@/routes/products';
import type {
    ProductArticleLink,
    ProductNavigationEntry,
    ProductPage,
    ProductRelatedLink,
} from '@/types';

type PageProps = {
    page: ProductPage;
    navigation: ProductNavigationEntry[];
    related: ProductRelatedLink[];
    articles: ProductArticleLink[];
};

/**
 * The glyph each feature card asks for by name, keyed by the `icon` value in
 * `App\Services\Seo\ProductPages`. An unknown key falls back to the tick so a
 * new feature never renders an empty card.
 */
const FEATURE_ICONS: Record<string, LucideIcon> = {
    shield: ShieldCheck,
    wallet: Wallet,
    users: Users,
    dnd: MessageSquareOff,
    workflow: Workflow,
    chart: ChartColumn,
    'sender-id': BadgeCheck,
    template: FileText,
    receipt: ReceiptText,
    clock: Clock,
    'caller-id': PhoneCall,
    voice: Phone,
    ivr: Layers,
    layers: Layers,
    mail: Mail,
    image: ImageIcon,
    paperclip: Paperclip,
    bounce: MailX,
    key: KeyRound,
    code: Code,
    webhook: Webhook,
};

/**
 * The link to each landing page, keyed by its URL segment, so the switcher can
 * walk the same catalogue the controller read the page from.
 */
const PRODUCT_ROUTES: Record<string, () => ReturnType<typeof features>> = {
    features: () => features(),
    'bulk-sms': () => bulkSms(),
    'voice-broadcast': () => voiceBroadcast(),
    'email-marketing': () => emailMarketing(),
    'sms-api': () => smsApi(),
};

export default function ProductShow({
    page,
    navigation,
    related,
    articles,
}: PageProps) {
    const { auth } = usePage().props;

    const primaryHref = auth.user ? dashboard() : clientSignup();
    const primaryLabel = auth.user ? 'Open dashboard' : 'Create an account';

    return (
        <>
            <Head title={page.meta_title}>
                <meta
                    head-key="description"
                    name="description"
                    content={page.meta_description}
                />
            </Head>

            <nav
                aria-label="Breadcrumb"
                className="flex items-center gap-2 pt-6 text-xs text-muted-foreground"
            >
                <Link href={home()} className="hover:text-foreground">
                    Home
                </Link>
                <span aria-hidden="true">/</span>
                <span className="text-foreground">{page.label}</span>
            </nav>

            <section className="py-10 lg:py-14">
                <div className="max-w-2xl animate-fade-in-up space-y-5">
                    <span className="inline-flex items-center gap-2 rounded-full bg-brand-soft px-3 py-1 text-xs font-medium text-accent-foreground ring-1 ring-brand/20">
                        <span className="flex size-1.5 rounded-full bg-brand" />
                        {page.eyebrow}
                    </span>

                    <h1 className="text-4xl leading-[1.05] font-semibold tracking-tight text-balance sm:text-5xl">
                        {page.title}
                    </h1>

                    <p className="text-base leading-relaxed text-muted-foreground">
                        {page.lede}
                    </p>

                    <div className="flex flex-wrap items-center gap-3">
                        <Button size="lg" asChild>
                            <Link href={primaryHref}>
                                {primaryLabel}
                                <ArrowRight />
                            </Link>
                        </Button>
                        <Button size="lg" variant="outline" asChild>
                            <Link href={pricing()}>See the price list</Link>
                        </Button>
                    </div>
                </div>
            </section>

            <section aria-labelledby="features-heading" className="mt-4">
                <div className="mb-4">
                    <h2
                        id="features-heading"
                        className="text-lg font-semibold tracking-tight"
                    >
                        What you get
                    </h2>
                    <p className="text-sm text-muted-foreground">
                        Every capability listed here is part of the same OmniCast
                        workspace your team signs in to.
                    </p>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    {page.features.map((feature, index) => {
                        const Icon = FEATURE_ICONS[feature.icon] ?? BadgeCheck;

                        return (
                            <div
                                key={feature.title}
                                className="sheen-sweep card-lift animate-fade-in-up rounded-xl border border-border/70 bg-card p-5 shadow-sm"
                                style={{ animationDelay: `${index * 60}ms` }}
                            >
                                <span className="mb-3 flex size-10 items-center justify-center rounded-xl brand-gradient-soft text-brand ring-1 ring-brand/15">
                                    <Icon className="size-5" />
                                </span>
                                <h3 className="font-medium">{feature.title}</h3>
                                <p className="mt-1 text-sm leading-relaxed text-muted-foreground">
                                    {feature.copy}
                                </p>
                            </div>
                        );
                    })}
                </div>
            </section>

            <section aria-labelledby="steps-heading" className="mt-12">
                <div className="mb-4">
                    <h2
                        id="steps-heading"
                        className="text-lg font-semibold tracking-tight"
                    >
                        How it works
                    </h2>
                </div>

                <ol className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {page.steps.map((step, index) => (
                        <li
                            key={step.title}
                            className="rounded-xl border border-border/70 bg-card p-5 shadow-sm"
                        >
                            <span
                                className={cn(
                                    'flex size-8 items-center justify-center rounded-lg text-sm font-semibold',
                                    'bg-brand-soft text-accent-foreground ring-1 ring-brand/20',
                                )}
                            >
                                {index + 1}
                            </span>
                            <h3 className="mt-3 font-medium">{step.title}</h3>
                            <p className="mt-1 text-sm leading-relaxed text-muted-foreground">
                                {step.copy}
                            </p>
                        </li>
                    ))}
                </ol>
            </section>

            <section aria-labelledby="faq-heading" className="mt-12">
                <div className="mb-4">
                    <h2
                        id="faq-heading"
                        className="text-lg font-semibold tracking-tight"
                    >
                        Questions people ask
                    </h2>
                </div>

                <dl className="grid gap-4 lg:grid-cols-2">
                    {page.faqs.map((faq) => (
                        <div
                            key={faq.question}
                            className="rounded-xl border border-border/70 bg-card p-5 shadow-sm"
                        >
                            <dt className="font-medium">{faq.question}</dt>
                            <dd className="mt-1 text-sm leading-relaxed text-muted-foreground">
                                {faq.answer}
                            </dd>
                        </div>
                    ))}
                </dl>
            </section>

            {related.length > 0 && (
                <section aria-labelledby="related-heading" className="mt-12">
                    <div className="mb-4">
                        <h2
                            id="related-heading"
                            className="text-lg font-semibold tracking-tight"
                        >
                            Related pages
                        </h2>
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        {related.map((item) => (
                            <Link
                                key={item.slug}
                                href={item.url}
                                className="card-lift flex flex-col rounded-xl border border-border/70 bg-card p-5 shadow-sm transition-colors hover:border-brand/40"
                            >
                                <span className="text-[11px] font-semibold tracking-[0.14em] text-muted-foreground uppercase">
                                    {item.label}
                                </span>
                                <span className="mt-1 font-medium">
                                    {item.title}
                                </span>
                                <span className="mt-1 text-sm leading-relaxed text-muted-foreground">
                                    {item.summary}
                                </span>
                                <span className="mt-3 inline-flex items-center gap-1 text-sm font-medium text-brand">
                                    Read more
                                    <ArrowRight className="size-4" />
                                </span>
                            </Link>
                        ))}
                    </div>
                </section>
            )}

            {articles.length > 0 && (
                <section aria-labelledby="articles-heading" className="mt-12">
                    <div className="mb-4">
                        <h2
                            id="articles-heading"
                            className="text-lg font-semibold tracking-tight"
                        >
                            Further reading
                        </h2>
                    </div>

                    <ul className="grid gap-3 sm:grid-cols-2">
                        {articles.map((article) => (
                            <li key={article.url}>
                                <Link
                                    href={article.url}
                                    className="flex items-center justify-between gap-3 rounded-xl border border-border/70 bg-card p-4 text-sm shadow-sm transition-colors hover:border-brand/40"
                                >
                                    <span>
                                        <span className="block font-medium">
                                            {article.title}
                                        </span>
                                        {article.category && (
                                            <span className="text-xs text-muted-foreground">
                                                {article.category}
                                            </span>
                                        )}
                                    </span>
                                    <ArrowRight className="size-4 shrink-0 text-brand" />
                                </Link>
                            </li>
                        ))}
                    </ul>
                </section>
            )}

            <section aria-labelledby="products-heading" className="mt-12">
                <div className="mb-4">
                    <h2
                        id="products-heading"
                        className="text-lg font-semibold tracking-tight"
                    >
                        Explore OmniCast
                    </h2>
                </div>

                <nav aria-label="Product pages" className="flex flex-wrap gap-2">
                    {navigation.map((item) => {
                        const route = PRODUCT_ROUTES[item.slug];
                        const isCurrent = item.slug === page.slug;

                        if (!route) {
                            return null;
                        }

                        return (
                            <Link
                                key={item.slug}
                                href={route()}
                                aria-current={isCurrent ? 'page' : undefined}
                                className={cn(
                                    'rounded-full px-3 py-1.5 text-xs font-medium transition-colors',
                                    isCurrent
                                        ? 'bg-brand-soft text-accent-foreground ring-1 ring-brand/20'
                                        : 'border border-border/70 text-muted-foreground hover:text-foreground',
                                )}
                            >
                                {item.label}
                            </Link>
                        );
                    })}
                </nav>
            </section>

            <section className="mt-12 rounded-2xl border border-border/70 bg-card p-8 text-center shadow-sm">
                <h2 className="text-2xl font-semibold tracking-tight text-balance">
                    Ready to send your first campaign?
                </h2>
                <p className="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-muted-foreground">
                    Create an account and top up the prepaid GHS wallet to start
                    building campaigns from the same workspace.
                </p>
                <div className="mt-5 flex flex-wrap items-center justify-center gap-3">
                    <Button size="lg" asChild>
                        <Link href={primaryHref}>
                            {primaryLabel}
                            <ArrowRight />
                        </Link>
                    </Button>
                    <Button size="lg" variant="outline" asChild>
                        <Link href={pricing()}>See the price list</Link>
                    </Button>
                </div>
            </section>
        </>
    );
}
