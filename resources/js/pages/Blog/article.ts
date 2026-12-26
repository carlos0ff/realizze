export interface Article {
    title: string
    subtitle: string | null
    slug: string
    cover: string | null
    category: { title: string; slug: string } | null
    published_at: string
}

export function articleDate(date: string) {
    return new Intl.DateTimeFormat('pt-BR', { dateStyle: 'long' }).format(new Date(date.replace(' ', 'T')))
}
